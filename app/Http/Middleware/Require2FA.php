<?php

namespace App\Http\Middleware;

use App\Services\TwoFactorAuthenticationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class Require2FA
{
    protected $twoFactorService;

    public function __construct(TwoFactorAuthenticationService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // Check if user should have 2FA enabled
        if ($this->twoFactorService->shouldEnforce2FA($user)) {
            // If 2FA is not set up, redirect to setup page
            if (!$this->twoFactorService->hasCompleted2FASetup($user)) {
                // Allow access to 2FA setup routes
                $allowedRoutes = [
                    '2fa.setup',
                    '2fa.enable',
                    '2fa.verify-setup',
                    'logout'
                ];

                if (!in_array($request->route()?->getName(), $allowedRoutes)) {
                    return Redirect::route('2fa.setup')
                        ->with('warning', 'You must enable two-factor authentication to access this feature.');
                }
            }
        }

        return $next($request);
    }
} 