<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authorisation check: being logged in is not enough,
 * the user must be allowed into the portal (administrator or staff) and the account must be active.
 * What each role may do inside is decided by the Gates in AppServiceProvider.
 */
class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_admin) {
            abort(403, 'Only portal staff can access this page.');
        }

        if (! $user->is_active) {
            abort(403, 'This account has been switched off. Please contact an administrator.');
        }

        return $next($request);
    }
}
