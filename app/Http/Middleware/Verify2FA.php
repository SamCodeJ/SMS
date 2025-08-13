<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;

class Verify2FA
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // If user has 2FA enabled, check if they've verified it in this session
        if (isset($user->two_factor_enabled) && $user->two_factor_enabled) {
            $sessionKey = '2fa_verified_' . $user->id;
            
            if (!Session::has($sessionKey)) {
                // Allow access to 2FA verification routes
                $allowedRoutes = [
                    '2fa.verify',
                    '2fa.verify.submit',
                    '2fa.recovery',
                    'logout'
                ];

                if (!in_array($request->route()?->getName(), $allowedRoutes)) {
                    return Redirect::route('2fa.verify')
                        ->with('info', 'Please verify your two-factor authentication code.');
                }
            }
        }

        return $next($request);
    }
} 