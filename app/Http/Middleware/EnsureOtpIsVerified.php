<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Verified OTP Middleware
 * Ensures user has verified their account via OTP before accessing protected routes
 */
class EnsureOtpIsVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If user is not authenticated, redirect to login
        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Please login to access this page.']);
        }

        // If user is not verified, redirect to OTP verification
        if (!$user->is_verified) {
            // Store email in session for OTP verification
            session(['registration_email' => $user->email]);
            
            return redirect()->route('otp.verify.form')
                ->withErrors(['warning' => 'Please verify your email before accessing this page.']);
        }

        return $next($request);
    }
}
