<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        // Already logged in? Go straight to the dashboard.
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->homeRoute());
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Only active accounts may sign in: portal staff / administrators, or donors who were given a donor login.
        // Passwords are verified against the bcrypt hash.
        $attempt = Auth::attempt(
            $credentials + ['is_active' => true],
            $request->boolean('remember')
        );

        // A donor login must belong to a donor profile; anything else is refused.
        if ($attempt && ! Auth::user()->is_admin && ! (Auth::user()->isDonorAccount() && Auth::user()->donor)) {
            Auth::logout();
            $attempt = false;
        }

        if (! $attempt) {
            // Keep the e-mail that was tried (never the password) so repeated guessing is visible to the admin.
            ActivityLog::record('login_failed', null, 'Failed sign-in for ' . $credentials['email'], null, 'Unknown user');

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match any active account.',
            ]);
        }

        $request->session()->regenerate(); // prevents session fixation

        ActivityLog::record('login', null, 'Signed in');

        // Staff and donors each land on their own dashboard.
        return redirect()->intended(route($request->user()->homeRoute()));
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLog::record('logout', null, 'Signed out'); // before the session ends, so we still know who it was

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
