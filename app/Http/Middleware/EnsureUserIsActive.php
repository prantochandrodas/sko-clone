<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->status !== 'active' || ($request->is('admin', 'admin/*') && $request->user()?->member()->exists())) {
            Auth::guard($request->is('member-profile*') ? 'member' : 'web')->logout();
            $request->session()->regenerate();
            $request->session()->regenerateToken();

            return to_route($request->is('member-profile*') ? 'frontend.login' : 'login')->withErrors(['login' => 'এই অ্যাকাউন্টটি বর্তমানে সক্রিয় নয়।']);
        }

        return $next($request);
    }
}
