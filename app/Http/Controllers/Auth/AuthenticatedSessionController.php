<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    protected TwoFactorService $twoFactorService;

    public function __construct(TwoFactorService $twoFactorService)
    {
        $this->twoFactorService = $twoFactorService;
    }

    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        // Log the login attempt
        $user->logLogin($request->ip(), $request->header('User-Agent'), 'success');

        // If user has 2FA enabled, redirect to 2FA verification
        if ($user->isTwoFactorEnabled()) {
            // Generate and send OTP
            $otp = $this->twoFactorService->generateEmailOtp();
            $this->twoFactorService->storeOtp($user, $otp);
            $this->twoFactorService->sendOtpEmail($user, $otp);

            return redirect()->route('two-factor.verify');
        }

        // Mark as verified in session for middleware
        session(['two_factor_verified' => true]);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
