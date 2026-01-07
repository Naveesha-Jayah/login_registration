<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\OtpController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\OAuthController;

/**
 * API Routes for Authentication
 * 
 * These routes are for API-based authentication and OAuth callbacks
 * All routes are prefixed with /api
 */

// OAuth Routes - These must be web routes but can be accessed via API
Route::prefix('oauth')->name('oauth.')->group(function () {
    // OAuth redirect routes
    Route::get('/{provider}/redirect', [OAuthController::class, 'redirectToProvider'])
        ->name('redirect')
        ->where('provider', 'google|facebook');
    
    // OAuth callback routes
    Route::get('/{provider}/callback', [OAuthController::class, 'handleProviderCallback'])
        ->name('callback')
        ->where('provider', 'google|facebook');
    
    // OAuth account linking (requires authentication)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/{provider}/link', [OAuthController::class, 'linkAccount'])
            ->name('link')
            ->where('provider', 'google|facebook');
        
        Route::post('/{provider}/unlink', [OAuthController::class, 'unlinkAccount'])
            ->name('unlink')
            ->where('provider', 'google|facebook');
    });
});

// Public API routes
Route::middleware('api')->group(function () {
    // Get authenticated user
    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });
    
    // Registration
    Route::post('/register', [RegisterController::class, 'register'])->name('api.register');
    
    // Login
    Route::post('/login', [LoginController::class, 'login'])->name('api.login');
    
    // OTP verification
    Route::post('/otp/verify', [OtpController::class, 'verify'])->name('api.otp.verify');
    Route::post('/otp/resend', [OtpController::class, 'resend'])->name('api.otp.resend');
    
    // Password reset
    Route::post('/password/forgot', [PasswordResetController::class, 'sendResetOtp'])->name('api.password.forgot');
    Route::post('/password/reset', [PasswordResetController::class, 'reset'])->name('api.password.reset');
    
    // Logout (requires authentication)
    Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'logout'])->name('api.logout');
});
