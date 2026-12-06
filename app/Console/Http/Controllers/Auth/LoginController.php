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
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Only active portal accounts (administrator or staff) may sign in. Passwords are verified against the bcrypt hash.
        $attempt = Auth::attempt(
            $credentials + ['is_admin' => true, 'is_active' => true],
            $request->boolean('remember')
        );

        if (! $attempt) {
            // Keep the e-mail that was tried (never the password) so repeated guessing is visible to the admin.
            ActivityLog::record('login_failed', null, 'Failed sign-in for ' . $credentials['email'], null, 'Unknown user');

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match any active portal account.',
            ]);
        }

        $request->session()->regenerate(); // prevents session fixation

        ActivityLog::record('login', null, 'Signed in');

        return redirect()->intended(route('dashboard'));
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
