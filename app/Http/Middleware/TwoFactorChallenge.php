<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorChallenge
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() === null) {
            return $next($request);
        }

        // Allow access to 2FA verification routes without completing challenge
        if ($request->routeIs('two-factor.*', 'logout')) {
            return $next($request);
        }

        // Check if user has 2FA enabled but hasn't completed the challenge in this session
        if ($request->user()->isTwoFactorEnabled() && !session()->has('two_factor_verified')) {
            return redirect()->route('two-factor.verify');
        }

        return $next($request);
    }
}
