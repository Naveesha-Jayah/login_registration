<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

/**
 * OTP Controller
 * Handles OTP verification for registration, password reset, and 2FA
 */
class OtpController extends Controller
{
    /**
     * Show OTP verification form
     *
     * @return View|RedirectResponse
     */
    public function showVerifyForm(): View|RedirectResponse
    {
        $email = session('registration_email') ?? session('reset_email');

        if (!$email) {
            return redirect()->route('register')
                ->withErrors(['error' => 'Session expired. Please register again.']);
        }

        return view('auth.verify-otp', compact('email'));
    }

    /**
     * Verify OTP code
     *
     * @param VerifyOtpRequest $request
     * @return RedirectResponse
     */
    public function verify(VerifyOtpRequest $request): RedirectResponse
    {
        $identifier = $request->identifier;
        $otp = $request->otp;
        $type = $request->type;

        // Verify OTP
        $isValid = Otp::verifyOtp($identifier, $otp, $type);

        if (!$isValid) {
            return back()
                ->withInput()
                ->withErrors(['otp' => 'Invalid or expired OTP. Please try again or request a new code.']);
        }

        // Handle different OTP types
        switch ($type) {
            case 'registration':
                return $this->handleRegistrationOtp($identifier);

            case 'password_reset':
                return $this->handlePasswordResetOtp($identifier);

            case 'login':
                return $this->handleLoginOtp($identifier);

            default:
                return back()->withErrors(['error' => 'Invalid OTP type.']);
        }
    }

    /**
     * Handle registration OTP verification
     *
     * @param string $identifier
     * @return RedirectResponse
     */
    private function handleRegistrationOtp(string $identifier): RedirectResponse
    {
        // Find user and mark as verified
        $user = User::where('email', $identifier)->first();

        if (!$user) {
            return back()->withErrors(['error' => 'User not found.']);
        }

        $user->markAsVerified();

        // Clear session
        session()->forget('registration_email');

        // Auto-login the user
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Email verified successfully! Welcome to your dashboard.');
    }

    /**
     * Handle password reset OTP verification
     *
     * @param string $identifier
     * @return RedirectResponse
     */
    private function handlePasswordResetOtp(string $identifier): RedirectResponse
    {
        // Store verified email in session for password reset form
        session(['verified_reset_email' => $identifier]);

        return redirect()->route('password.reset.form')
            ->with('success', 'OTP verified! Please enter your new password.');
    }

    /**
     * Handle login OTP verification (2FA)
     *
     * @param string $identifier
     * @return RedirectResponse
     */
    private function handleLoginOtp(string $identifier): RedirectResponse
    {
        $user = User::where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (!$user) {
            return back()->withErrors(['error' => 'User not found.']);
        }

        // Log the user in
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Login successful! Welcome back, ' . $user->name . '!');
    }

    /**
     * Resend OTP
     *
     * @return RedirectResponse
     */
    public function resend(): RedirectResponse
    {
        $email = session('registration_email') ?? session('reset_email');

        if (!$email) {
            return back()->withErrors(['error' => 'Session expired.']);
        }

        // Determine OTP type from session
        $type = session('registration_email') ? 'registration' : 'password_reset';

        // Generate new OTP
        $otp = Otp::createOtp(
            identifier: $email,
            type: $type,
            channel: 'email',
            expiryMinutes: 10
        );

        // Send OTP via email
        try {
            $user = User::where('email', $email)->first();
            \Mail::to($email)->send(new \App\Mail\OtpMail($otp->otp, $user->name ?? 'User'));
            
            return back()->with('success', 'OTP has been resent to your email.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to resend OTP. Please try again.']);
        }
    }
}
