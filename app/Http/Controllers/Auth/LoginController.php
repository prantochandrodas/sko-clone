<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        return $this->authenticate($request, 'web');
    }

    public function memberStore(LoginRequest $request): RedirectResponse
    {
        return $this->authenticate($request, 'member');
    }

    private function authenticate(LoginRequest $request, string $guard): RedirectResponse
    {
        $login = $request->validated('login');
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::guard($guard)->attempt([
            $field => $login,
            'password' => $request->validated('password'),
            'status' => 'active',
        ], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'login' => ui('ইমেইল / ইউজারনেম অথবা পাসওয়ার্ড সঠিক নয়।'),
            ]);
        }

        $request->session()->regenerate();
        Auth::guard($guard)->user()->update(['last_login_at' => now()]);

        if ($guard === 'member') {
            $request->session()->forget('url.intended');

            return to_route('frontend.profile');
        }

        return redirect()->intended(route('admin.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        return $this->logout($request, 'web');
    }

    public function memberDestroy(Request $request): RedirectResponse
    {
        return $this->logout($request, 'member');
    }

    private function logout(Request $request, string $guard): RedirectResponse
    {
        Auth::guard($guard)->logout();
        if (Auth::guard($guard === 'web' ? 'member' : 'web')->check()) {
            $request->session()->regenerate();
        } else {
            $request->session()->invalidate();
        }
        $request->session()->regenerateToken();

        return to_route($guard === 'member' ? 'frontend.login' : 'login')->with('status', ui('সফলভাবে লগআউট হয়েছে।'));
    }
}
