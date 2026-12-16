<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the donor dashboard: the user must be logged in, active, have the donor role
 * and be linked to a donor profile. Staff accounts are sent to the staff dashboard instead.
 */
class EnsureDonor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_active) {
            abort(403, 'This account has been switched off. Please contact an administrator.');
        }

        if ($user->is_admin) {
            return redirect()->route('dashboard'); // staff use the staff portal
        }

        if (! $user->isDonorAccount() || ! $user->donor) {
            abort(403, 'This page is for registered donors only.');
        }

        return $next($request);
    }
}
