<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User Model - Enhanced with OAuth and OTP verification support
 * 
 * Features:
 * - Standard email/password authentication
 * - Phone number authentication
 * - OTP verification for registration
 * - OAuth login (Google, Facebook)
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',           // Phone number for SMS authentication
        'password',
        'is_verified',     // OTP verification status
        'google_id',       // Google OAuth ID
        'facebook_id',     // Facebook OAuth ID
        'avatar',          // Profile picture URL from OAuth
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Check if user has verified their account via OTP
     *
     * @return bool
     */
    public function isVerified(): bool
    {
        return $this->is_verified;
    }

    /**
     * Mark user as verified
     *
     * @return bool
     */
    public function markAsVerified(): bool
    {
        $this->is_verified = true;
        $this->email_verified_at = now();
        return $this->save();
    }

    /**
     * Check if user registered via OAuth
     *
     * @return bool
     */
    public function isOAuthUser(): bool
    {
        return !empty($this->google_id) || !empty($this->facebook_id);
    }

    /**
     * Get user's OTPs
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function otps()
    {
        return $this->hasMany(Otp::class, 'identifier', 'email');
    }
}
