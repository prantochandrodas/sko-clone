<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberWorkflowAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('member');
        if (! $user) {
            return $next($request);
        }
        $user->unsetRelation('member');
        $member = $user->member;
        if (! $member) {
            return $next($request);
        }
        $correction = $member->canCorrectInformation();
        if ($member->status === 'active' && ! $correction) {
            return $next($request);
        }
        $allowed = ['frontend.profile', 'frontend.logout', 'locale.update'];
        if ($correction) {
            $allowed = [...$allowed, 'frontend.profile.edit', 'frontend.profile.update'];
        }
        if (! $request->routeIs(...$allowed)) {
            if ($request->isMethod('GET') && ! $request->expectsJson()) {
                return to_route('frontend.profile');
            }
            abort(403);
        }

        return $next($request);
    }
}
