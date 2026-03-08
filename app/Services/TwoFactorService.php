<?php

namespace App\Services;

use App\Models\User;
use App\Models\TwoFactorSecret;
use Illuminate\Support\Str;

class TwoFactorService
{
    /**
     * Generate a new 2FA secret for a user
     */
    public function generateSecret(User $user): TwoFactorSecret
    {
        // Generate backup codes
        $backupCodes = $this->generateBackupCodes();

        // Create a simple random secret (for email OTP approach)
        $secret = Str::random(32);

        return $user->twoFactorSecret()->create([
            'secret' => $secret,
            'backup_codes' => $backupCodes,
        ]);
    }

    /**
     * Generate backup recovery codes
     */
    public function generateBackupCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(Str::random(8));
        }
        return $codes;
    }

    /**
     * Generate a time-based OTP for email delivery
     * Returns a 6-digit code valid for 10 minutes
     */
    public function generateEmailOtp(): string
    {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Verify an OTP code (stores it in cache for 10 minutes)
     * For production, store in dedicated table with expiration
     */
    public function verifyOtp(User $user, string $otp): bool
    {
        $key = 'otp_' . $user->id;
        $storedOtp = cache()->get($key);

        return $storedOtp === $otp;
    }

    /**
     * Store an OTP in cache for verification
     */
    public function storeOtp(User $user, string $otp): void
    {
        $key = 'otp_' . $user->id;
        cache()->put($key, $otp, now()->addMinutes(10));
    }

    /**
     * Send OTP to user's email
     */
    public function sendOtpEmail(User $user, string $otp): void
    {
        // Use immediate notification (not queued) for testing
        $user->notify(new \App\Notifications\TwoFactorOtpNotificationImmediate($otp));
    }

    /**
     * Use a backup code and remove it from the list
     */
    public function useBackupCode(User $user, string $code): bool
    {
        $twoFactor = $user->twoFactorSecret;
        if (!$twoFactor) {
            return false;
        }

        $codes = $twoFactor->backup_codes ?? [];
        $index = array_search(strtoupper($code), $codes);

        if ($index === false) {
            return false;
        }

        // Remove the used code
        unset($codes[$index]);
        $twoFactor->update(['backup_codes' => array_values($codes)]);

        return true;
    }

    /**
     * Get remaining backup codes count
     */
    public function getRemainingBackupCodesCount(User $user): int
    {
        $twoFactor = $user->twoFactorSecret;
        return $twoFactor ? count($twoFactor->backup_codes ?? []) : 0;
    }

    /**
     * Disable 2FA for a user
     */
    public function disable(User $user): void
    {
        $user->disableTwoFactor();
    }
}
