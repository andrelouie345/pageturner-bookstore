<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    protected TwoFactorService $service;

    public function __construct(TwoFactorService $service)
    {
        $this->service = $service;
    }

    /**
     * Show the 2FA verification page
     */
    public function show(): View
    {
        return view('auth.two-factor.verify', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Verify the OTP code
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = auth()->user();

        if ($this->service->verifyOtp($user, $request->code)) {
            session(['two_factor_verified' => true]);
            return redirect()->intended(route('home'))->with('success', '2FA verification successful.');
        }

        return back()->withErrors(['code' => 'Invalid verification code.'])->onlyInput('code');
    }

    /**
     * Use a backup code instead
     */
    public function verifyBackupCode(Request $request): RedirectResponse
    {
        $request->validate([
            'backup_code' => 'required|string',
        ]);

        $user = auth()->user();

        if ($this->service->useBackupCode($user, $request->backup_code)) {
            session(['two_factor_verified' => true]);
            return redirect()->intended(route('home'))->with('success', '2FA verification successful using backup code. Please generate new backup codes soon.');
        }

        return back()->withErrors(['backup_code' => 'Invalid backup code.'])->onlyInput('backup_code');
    }

    /**
     * Show the 2FA setup page
     */
    public function setup(): View
    {
        $user = auth()->user();
        
        if ($user->isTwoFactorEnabled()) {
            return view('auth.two-factor.manage', [
                'user' => $user,
                'remainingCodes' => $this->service->getRemainingBackupCodesCount($user),
            ]);
        }

        return view('auth.two-factor.setup', [
            'user' => $user,
        ]);
    }

    /**
     * Enable 2FA for the user
     */
    public function enable(Request $request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->isTwoFactorEnabled()) {
            return redirect()->back()->with('info', '2FA is already enabled.');
        }

        // Generate new secret and backup codes
        $twoFactorSecret = $this->service->generateSecret($user);

        // Send test OTP email
        $otp = $this->service->generateEmailOtp();
        $this->service->storeOtp($user, $otp);
        $this->service->sendOtpEmail($user, $otp);

        session([
            'two_factor_setup' => true,
            'two_factor_secret_id' => $twoFactorSecret->id,
        ]);

        return redirect()->route('two-factor.confirm')
            ->with('success', 'A verification code has been sent to your email. Check your inbox to continue.');
    }

    /**
     * Show confirmation page for 2FA setup
     */
    public function confirm(): View
    {
        if (!session('two_factor_setup')) {
            return redirect()->route('two-factor.setup');
        }

        return view('auth.two-factor.confirm', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Confirm 2FA setup with OTP
     */
    public function confirmSetup(Request $request): RedirectResponse
    {
        if (!session('two_factor_setup')) {
            return redirect()->route('two-factor.setup');
        }

        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = auth()->user();

        if (!$this->service->verifyOtp($user, $request->code)) {
            return back()->withErrors(['code' => 'Invalid verification code.'])->onlyInput('code');
        }

        // Confirm the 2FA secret
        $twoFactor = $user->twoFactorSecret;
        if ($twoFactor) {
            $twoFactor->confirm();
        }

        $user->enableTwoFactor();

        session()->forget(['two_factor_setup', 'two_factor_secret_id']);

        return redirect()->route('two-factor.setup')
            ->with('success', '2FA has been enabled successfully. Save your backup codes in a safe place.');
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|current-password',
        ]);

        $user = auth()->user();
        $this->service->disable($user);

        return redirect()->back()->with('success', '2FA has been disabled.');
    }

    /**
     * Resend OTP code
     */
    public function resendOtp(): RedirectResponse
    {
        $user = auth()->user();
        
        $otp = $this->service->generateEmailOtp();
        $this->service->storeOtp($user, $otp);
        $this->service->sendOtpEmail($user, $otp);

        return back()->with('success', 'A new verification code has been sent to your email.');
    }
}
