<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\OAuthController;
use App\Http\Controllers\DashboardController;

/**
 * Web Routes - Authentication System
 * 
 * This file contains all web routes for the authentication system including:
 * - User registration with OTP verification
 * - Login with email/phone and password
 * - Password reset via email
 * - OAuth login (Google, Facebook)
 * - Protected dashboard routes
 */

// Guest routes (only accessible when not authenticated)
Route::middleware('guest')->group(function () {
    
    // Registration routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
    
    // Login routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    
    // Password reset routes
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetOtp'])->name('password.forgot.submit');
    Route::get('/reset-password', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.reset.submit');
    
    // OAuth routes
    Route::get('/oauth/{provider}/redirect', [OAuthController::class, 'redirectToProvider'])
        ->name('oauth.redirect')
        ->where('provider', 'google|facebook');
});

// OTP verification routes (accessible to guests and authenticated users)
Route::get('/verify-otp', [OtpController::class, 'showVerifyForm'])->name('otp.verify.form');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.verify.submit');
Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');

// OAuth callback (must be accessible to guests)
Route::get('/oauth/{provider}/callback', [OAuthController::class, 'handleProviderCallback'])
    ->name('oauth.callback')
    ->where('provider', 'google|facebook');

// Authenticated routes
Route::middleware('auth')->group(function () {
    
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Dashboard and protected routes (requires OTP verification)
    Route::middleware('verified.otp')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // OAuth account linking/unlinking
        Route::post('/oauth/{provider}/link', [OAuthController::class, 'linkAccount'])
            ->name('oauth.link')
            ->where('provider', 'google|facebook');
        Route::post('/oauth/{provider}/unlink', [OAuthController::class, 'unlinkAccount'])
            ->name('oauth.unlink')
            ->where('provider', 'google|facebook');
    });
});

// Student CRUD routes (protected)
Route::middleware(['auth', 'verified.otp'])->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('students.index');
    Route::get('/add', [StudentController::class, 'create'])->name('students.create');
    Route::post('/store', [StudentController::class, 'store'])->name('students.store');
    Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('students.edit');
    Route::post('/update/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::get('/delete/{id}', [StudentController::class, 'destroy'])->name('students.delete');
});

// Welcome/Home page
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');


