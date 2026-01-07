<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

/**
 * Registration Controller
 * Handles user registration with OTP verification
 */
class RegisterController extends Controller
{
    /**
     * Show the registration form
     *
     * @return View
     */
    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    /**
     * Handle user registration
     * Creates user account and sends OTP for verification
     *
     * @param RegisterRequest $request
     * @return RedirectResponse
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        try {
            // Create user account (not verified yet)
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'is_verified' => false,
            ]);

            // Generate OTP for email verification
            $otp = Otp::createOtp(
                identifier: $request->email,
                type: 'registration',
                channel: 'email',
                expiryMinutes: 10
            );

            // Send OTP via email
            try {
                Mail::to($user->email)->send(new OtpMail($otp->otp, $user->name));
            } catch (\Exception $e) {
                // Log email error but continue
                \Log::error('Failed to send OTP email: ' . $e->getMessage());
            }

            // Store email in session for OTP verification page
            session(['registration_email' => $request->email]);

            return redirect()->route('otp.verify.form')
                ->with('success', 'Registration successful! Please verify your email with the OTP code we sent you.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Registration failed. Please try again. ' . $e->getMessage()]);
        }
    }

    /**
     * Resend OTP for registration
     *
     * @return RedirectResponse
     */
    public function resendOtp(): RedirectResponse
    {
        $email = session('registration_email');

        if (!$email) {
            return redirect()->route('register')
                ->withErrors(['error' => 'Session expired. Please register again.']);
        }

        // Generate new OTP
        $otp = Otp::createOtp(
            identifier: $email,
            type: 'registration',
            channel: 'email',
            expiryMinutes: 10
        );

        // Get user
        $user = User::where('email', $email)->first();

        // Send OTP via email
        try {
            Mail::to($email)->send(new OtpMail($otp->otp, $user->name ?? 'User'));
            
            return back()->with('success', 'OTP has been resent to your email.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to resend OTP. Please try again.']);
        }
    }
}
