<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Login Controller
 * Handles user authentication with email/phone and password
 */
class LoginController extends Controller
{
    /**
     * Show the login form
     *
     * @return View
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle user login
     * Supports login with email or phone number
     *
     * @param LoginRequest $request
     * @return RedirectResponse
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('login', 'password');
        $remember = $request->boolean('remember');
        $loginField = $credentials['login'];

        // Determine if login is email or phone
        $fieldType = filter_var($loginField, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        // Find user by email or phone
        $user = User::where($fieldType, $loginField)->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors(['login' => 'Invalid credentials. Please check your email/phone and password.']);
        }

        // Check if user is verified
        if (!$user->is_verified) {
            // Store email for OTP verification
            session(['registration_email' => $user->email]);
            
            return redirect()->route('otp.verify.form')
                ->withErrors(['warning' => 'Your account is not verified. Please verify your email with OTP.']);
        }

        // Log the user in
        Auth::login($user, $remember);

        // Regenerate session to prevent fixation attacks
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Welcome back, ' . $user->name . '!');
    }

    /**
     * Handle user logout
     *
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
