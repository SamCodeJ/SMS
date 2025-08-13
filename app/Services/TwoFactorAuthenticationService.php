<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class TwoFactorAuthenticationService
{
    /**
     * Enable two-factor authentication for a user.
     */
    public function enable(User $user): array
    {
        if ($user->two_factor_enabled) {
            throw new \Exception('Two-factor authentication is already enabled for this user.');
        }

        $secret = $this->generateSecret();
        $recoveryCodes = $this->generateRecoveryCodes();

        $user->update([
            'two_factor_secret' => Crypt::encryptString($secret),
            'two_factor_recovery_codes' => $this->encryptRecoveryCodes($recoveryCodes),
            'two_factor_enabled' => true,
            'two_factor_enabled_at' => now(),
        ]);

        // Log the 2FA enablement
        AuditService::logSecurityEvent(
            'two_factor_enabled',
            'Two-factor authentication enabled for user',
            ['user_id' => $user->id]
        );

        return [
            'secret' => $secret,
            'qr_code_url' => $this->generateQrCodeUrl($user, $secret),
            'recovery_codes' => $recoveryCodes,
        ];
    }

    /**
     * Disable two-factor authentication for a user.
     */
    public function disable(User $user): void
    {
        if (!$user->two_factor_enabled) {
            throw new \Exception('Two-factor authentication is not enabled for this user.');
        }

        $user->update([
            'two_factor_enabled' => false,
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_enabled_at' => null,
        ]);

        // Log the 2FA disablement
        AuditService::logSecurityEvent(
            'two_factor_disabled',
            'Two-factor authentication disabled for user',
            ['user_id' => $user->id]
        );
    }

    /**
     * Verify a TOTP code.
     */
    public function verify(User $user, string $code): bool
    {
        if (!$user->two_factor_enabled || !$user->two_factor_secret) {
            return false;
        }

        // Clean the code (remove spaces and make uppercase)
        $code = strtoupper(str_replace(' ', '', $code));

        // Check if it's a recovery code
        if ($this->verifyRecoveryCode($user, $code)) {
            return true;
        }

        // Verify TOTP code
        $secret = Crypt::decryptString($user->two_factor_secret);
        return $this->verifyTotpCode($secret, $code);
    }

    /**
     * Generate recovery codes for the user.
     */
    public function generateNewRecoveryCodes(User $user): array
    {
        if (!$user->two_factor_enabled) {
            throw new \Exception('Two-factor authentication is not enabled for this user.');
        }

        $recoveryCodes = $this->generateRecoveryCodes();
        
        $user->update([
            'two_factor_recovery_codes' => $this->encryptRecoveryCodes($recoveryCodes),
        ]);

        // Log recovery code regeneration
        AuditService::logSecurityEvent(
            'two_factor_recovery_codes_regenerated',
            'Two-factor recovery codes regenerated',
            ['user_id' => $user->id]
        );

        return $recoveryCodes;
    }

    /**
     * Check if user should be forced to use 2FA.
     */
    public function shouldEnforce2FA(User $user): bool
    {
        $sensitiveRoles = ['super_admin', 'class_teacher', 'subject_teacher'];
        return in_array($user->role->slug ?? '', $sensitiveRoles);
    }

    /**
     * Check if user has completed 2FA setup when required.
     */
    public function hasCompleted2FASetup(User $user): bool
    {
        if (!$this->shouldEnforce2FA($user)) {
            return true;
        }

        return $user->two_factor_enabled;
    }

    /**
     * Generate a secure secret for TOTP.
     */
    protected function generateSecret(): string
    {
        // Generate a 32-character base32 secret
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    /**
     * Generate recovery codes.
     */
    protected function generateRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(Str::random(4) . '-' . Str::random(4));
        }
        return $codes;
    }

    /**
     * Encrypt recovery codes for storage.
     */
    protected function encryptRecoveryCodes(array $codes): array
    {
        return array_map(function ($code) {
            return [
                'code' => Crypt::encryptString($code),
                'used_at' => null,
            ];
        }, $codes);
    }

    /**
     * Verify a recovery code.
     */
    protected function verifyRecoveryCode(User $user, string $code): bool
    {
        if (!$user->two_factor_recovery_codes) {
            return false;
        }

        $recoveryCodes = $user->two_factor_recovery_codes;
        $codeFound = false;

        foreach ($recoveryCodes as $index => $recoveryCode) {
            if ($recoveryCode['used_at'] !== null) {
                continue; // Skip already used codes
            }

            $decryptedCode = Crypt::decryptString($recoveryCode['code']);
            if (hash_equals($decryptedCode, $code)) {
                // Mark this recovery code as used
                $recoveryCodes[$index]['used_at'] = now();
                $user->update([
                    'two_factor_recovery_codes' => $recoveryCodes,
                    'last_used_recovery_code_at' => now(),
                ]);

                // Log recovery code usage
                AuditService::logSecurityEvent(
                    'two_factor_recovery_code_used',
                    'Two-factor recovery code used',
                    ['user_id' => $user->id, 'code_index' => $index]
                );

                $codeFound = true;
                break;
            }
        }

        return $codeFound;
    }

    /**
     * Verify TOTP code against secret.
     */
    protected function verifyTotpCode(string $secret, string $code): bool
    {
        // Simple TOTP implementation
        // In production, you might want to use a dedicated library like spomky-labs/otphp
        
        $timeSlice = floor(time() / 30);
        
        // Check current time slice and previous one (for clock skew tolerance)
        for ($i = 0; $i <= 1; $i++) {
            $calculatedCode = $this->generateTotpCode($secret, $timeSlice - $i);
            if (hash_equals($calculatedCode, $code)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Generate TOTP code for a given time slice.
     */
    protected function generateTotpCode(string $secret, int $timeSlice): string
    {
        // Convert secret from base32
        $key = $this->base32Decode($secret);
        
        // Pack time slice as 64-bit big endian
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        
        // Generate HMAC
        $hash = hash_hmac('sha1', $time, $key, true);
        
        // Dynamic truncation
        $offset = ord($hash[19]) & 0xf;
        $code = (
            ((ord($hash[$offset + 0]) & 0x7f) << 24) |
            ((ord($hash[$offset + 1]) & 0xff) << 16) |
            ((ord($hash[$offset + 2]) & 0xff) << 8) |
            (ord($hash[$offset + 3]) & 0xff)
        ) % 1000000;
        
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Generate QR code URL for authenticator apps.
     */
    protected function generateQrCodeUrl(User $user, string $secret): string
    {
        $issuer = config('app.name', 'School Management System');
        $label = $user->email;
        
        $params = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits' => 6,
            'period' => 30,
        ]);
        
        $otpauth = "otpauth://totp/{$label}?{$params}";
        
        // Generate QR code URL using Google Charts API (for simplicity)
        return "https://chart.googleapis.com/chart?chs=200x200&chld=M|0&cht=qr&chl=" . urlencode($otpauth);
    }

    /**
     * Simple base32 decoder.
     */
    protected function base32Decode(string $input): string
    {
        $map = [
            'A' => 0,  'B' => 1,  'C' => 2,  'D' => 3,  'E' => 4,  'F' => 5,  'G' => 6,  'H' => 7,
            'I' => 8,  'J' => 9,  'K' => 10, 'L' => 11, 'M' => 12, 'N' => 13, 'O' => 14, 'P' => 15,
            'Q' => 16, 'R' => 17, 'S' => 18, 'T' => 19, 'U' => 20, 'V' => 21, 'W' => 22, 'X' => 23,
            'Y' => 24, 'Z' => 25, '2' => 26, '3' => 27, '4' => 28, '5' => 29, '6' => 30, '7' => 31
        ];

        $input = strtoupper($input);
        $output = '';
        $buffer = 0;
        $bits = 0;

        for ($i = 0; $i < strlen($input); $i++) {
            $char = $input[$i];
            if (isset($map[$char])) {
                $buffer = ($buffer << 5) | $map[$char];
                $bits += 5;
                if ($bits >= 8) {
                    $output .= chr(($buffer >> ($bits - 8)) & 0xFF);
                    $bits -= 8;
                }
            }
        }

        return $output;
    }
} 