<?php

namespace App\Http\Controllers;

use App\Services\TwoFactorAuthenticationService;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class TwoFactorController extends Controller
{
    protected $twoFactorService;

    public function __construct(TwoFactorAuthenticationService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Show 2FA setup page.
     */
    public function setup(): View
    {
        $user = Auth::user();

        return view('auth.2fa-setup', [
            'user' => $user,
            'requires_2fa' => $this->twoFactorService->shouldEnforce2FA($user),
            'is_enabled' => $user->two_factor_enabled,
        ]);
    }

    /**
     * Enable 2FA for the user.
     */
    public function enable(): JsonResponse
    {
        try {
            $user = Auth::user();
            $result = $this->twoFactorService->enable($user);

            return response()->json([
                'success' => true,
                'message' => 'Two-factor authentication has been enabled.',
                'data' => [
                    'qr_code_url' => $result['qr_code_url'],
                    'secret' => $result['secret'],
                    'recovery_codes' => $result['recovery_codes'],
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Verify 2FA setup with a test code.
     */
    public function verifySetup(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = Auth::user();
        $isValid = $this->twoFactorService->verify($user, $request->code);

        if ($isValid) {
            return response()->json([
                'success' => true,
                'message' => 'Two-factor authentication setup completed successfully!'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authentication code. Please try again.'
            ], 400);
        }
    }

    /**
     * Disable 2FA for the user.
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|current_password',
        ]);

        try {
            $user = Auth::user();
            
            // Check if 2FA is required for this user
            if ($this->twoFactorService->shouldEnforce2FA($user)) {
                return back()->withErrors([
                    'error' => 'Two-factor authentication cannot be disabled for your role.'
                ]);
            }

            $this->twoFactorService->disable($user);

            return back()->with('success', 'Two-factor authentication has been disabled.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show 2FA verification page.
     */
    public function verify(): View
    {
        return view('auth.2fa-verify');
    }

    /**
     * Verify 2FA code during login.
     */
    public function verifySubmit(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = Auth::user();
        $isValid = $this->twoFactorService->verify($user, $request->code);

        if ($isValid) {
            // Store 2FA verification in session
            Session::put('2fa_verified_' . $user->id, true);
            
            // Log successful 2FA verification
            AuditService::logAuth('two_factor_verified', $user, [
                'method' => strlen($request->code) === 6 ? 'totp' : 'recovery_code'
            ]);

            return Redirect::intended('/dashboard')
                ->with('success', 'Two-factor authentication verified successfully.');
        } else {
            // Log failed 2FA attempt
            AuditService::logSecurityEvent(
                'two_factor_failed',
                'Failed two-factor authentication attempt',
                ['user_id' => $user->id, 'ip_address' => $request->ip()]
            );

            return back()->withErrors([
                'code' => 'Invalid authentication code. Please try again.'
            ]);
        }
    }

    /**
     * Show recovery codes page.
     */
    public function showRecoveryCodes(): View|RedirectResponse
    {
        $user = Auth::user();
        
        if (!$user->two_factor_enabled) {
            return redirect()->route('2fa.setup')
                ->with('error', 'Two-factor authentication is not enabled.');
        }

        // Decrypt recovery codes for display
        $recoveryCodes = [];
        if ($user->two_factor_recovery_codes) {
            foreach ($user->two_factor_recovery_codes as $recoveryCode) {
                if ($recoveryCode['used_at'] === null) {
                    $recoveryCodes[] = \Illuminate\Support\Facades\Crypt::decryptString($recoveryCode['code']);
                }
            }
        }

        return view('auth.2fa-recovery-codes', [
            'recovery_codes' => $recoveryCodes
        ]);
    }

    /**
     * Generate new recovery codes.
     */
    public function generateRecoveryCodes(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => 'required|current_password',
        ]);

        try {
            $user = Auth::user();
            $newCodes = $this->twoFactorService->generateNewRecoveryCodes($user);

            return redirect()->route('2fa.recovery-codes')
                ->with('success', 'New recovery codes have been generated.')
                ->with('new_codes', $newCodes);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Show recovery code entry form.
     */
    public function recovery(): View
    {
        return view('auth.2fa-recovery');
    }

    /**
     * Check 2FA status for the current user.
     */
    public function status(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'enabled' => $user->two_factor_enabled,
            'required' => $this->twoFactorService->shouldEnforce2FA($user),
            'setup_complete' => $this->twoFactorService->hasCompleted2FASetup($user),
            'enabled_at' => $user->two_factor_enabled_at?->format('Y-m-d H:i:s'),
        ]);
    }
} 