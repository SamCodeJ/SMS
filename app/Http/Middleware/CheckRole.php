<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            abort(401, 'Authentication required.');
        }

        $user = $request->user();

        // Check if user is active
        if (!$user->is_active) {
            abort(403, 'Your account has been deactivated. Please contact the administrator.');
        }

        // Check if user's role is active
        if (!$user->role || !$user->role->is_active) {
            abort(403, 'Your role has been deactivated. Please contact the administrator.');
        }

        // Check if role parameter contains multiple roles (separated by |)
        if (strpos($role, '|') !== false) {
            // Multiple roles - check if user has any of them
            $roles = explode('|', $role);
            if (!$user->hasAnyRole($roles)) {
                abort(403, 'You do not have the required role to access this resource.');
            }
        } else {
            // Single role - check if user has the specific role
            if (!$user->hasRole($role)) {
                abort(403, 'You do not have the required role to access this resource.');
            }
        }

        return $next($request);
    }
} 