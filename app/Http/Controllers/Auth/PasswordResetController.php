<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use App\Models\Otp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\OtpMail;

/**
 * Password Reset Controller
 * Handles password reset via email with OTP verification
 */
class PasswordResetController extends Controller
{
    /**
     * Show forgot password form
     *
     * @return View
     */
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset OTP
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function sendResetOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.exists' => 'No account found with this email address.',
        ]);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        // Generate OTP for password reset
        $otp = Otp::createOtp(
            identifier: $email,
            type: 'password_reset',
            channel: 'email',
            expiryMinutes: 10
        );

        // Send OTP via email
        try {
            Mail::to($email)->send(new OtpMail($otp->otp, $user->name, 'password reset'));
            
            // Store email in session for OTP verification
            session(['reset_email' => $email]);

            return redirect()->route('otp.verify.form')
                ->with('success', 'Password reset OTP has been sent to your email.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Failed to send OTP. Please try again.']);
        }
    }

    /**
     * Show password reset form (after OTP verification)
     *
     * @return View|RedirectResponse
     */
    public function showResetForm(): View|RedirectResponse
    {
        $email = session('verified_reset_email');

        if (!$email) {
            return redirect()->route('password.forgot')
                ->withErrors(['error' => 'Please verify your email first.']);
        }

        return view('auth.reset-password', compact('email'));
    }

    /**
     * Handle password reset
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'email.required' => 'Email address is required.',
            'email.exists' => 'No account found with this email.',
            'password.required' => 'New password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters.',
        ]);

        $email = $request->email;

        // Verify email matches session (security check)
        if ($email !== session('verified_reset_email')) {
            return back()->withErrors(['error' => 'Invalid request. Please start over.']);
        }

        // Find user and update password
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['error' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Clear session
        session()->forget(['reset_email', 'verified_reset_email']);

        return redirect()->route('login')
            ->with('success', 'Password reset successfully! You can now login with your new password.');
    }
}
