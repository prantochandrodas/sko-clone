<?php

namespace App\Http\Middleware;

use App\Helpers\UserAccess;
use App\Models\Committee;
use App\Models\CommitteeMemberApplication;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCommitteeAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->routeIs('admin.committees.*')) {
            return $next($request);
        }
        $allowed = UserAccess::committeeIds($request->user());
        if ($allowed === null) {
            return $next($request);
        }

        $writing = ! $request->isMethodSafe();
        $requested = [];
        foreach ($request->route()->parameters() as $parameter) {
            if ($parameter instanceof CommitteeMemberApplication) {
                $requested[] = $parameter->committee_id;
            }
            if ($writing && $parameter instanceof Committee) {
                $requested[] = $parameter->id;
            }
        }
        if ($writing) {
            // A file import can change any committee
            abort_if($request->routeIs('admin.committees.import'), 403);
            $requested = [...$requested, ...(array) $request->input('committee_id'), ...(array) $request->input('committee_ids')];
        }
        foreach ($requested as $id) {
            abort_unless(is_numeric($id) && in_array((int) $id, $allowed, true), 403, 'এই কমিটিতে আপনার প্রবেশাধিকার নেই।');
        }

        return $next($request);
    }
}
