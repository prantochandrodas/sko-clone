<?php

use App\Http\Middleware\ApplySystemSettings;
use App\Http\Middleware\EnsureCommitteeAccess;
use App\Http\Middleware\EnsureMemberWorkflowAccess;
use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [ApplySystemSettings::class, EnsureMemberWorkflowAccess::class, EnsureCommitteeAccess::class]);
        $middleware->alias(['active' => EnsureUserIsActive::class]);
        $middleware->redirectGuestsTo(fn (Request $request): string => route($request->is('member-profile*', 'member-logout') ? 'frontend.login' : 'login'));
        $middleware->redirectUsersTo(fn (Request $request): string => route($request->is('member-login') ? 'frontend.profile' : 'admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
