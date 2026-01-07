<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * OTP Model - Handles One-Time Password storage and verification
 * 
 * Used for:
 * - User registration verification
 * - Password reset verification
 * - Two-factor authentication
 */
class Otp extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'identifier',    // Email or phone number
        'otp',          // 6-digit OTP code
        'type',         // registration, password_reset, login
        'channel',      // email or sms
        'is_verified',  // Verification status
        'expires_at',   // Expiration timestamp
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_verified' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Generate a random 6-digit OTP code
     *
     * @return string
     */
    public static function generateCode(): string
    {
        return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Check if OTP is expired
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if OTP is valid (not expired and not verified)
     *
     * @return bool
     */
    public function isValid(): bool
    {
        return !$this->is_verified && !$this->isExpired();
    }

    /**
     * Mark OTP as verified
     *
     * @return bool
     */
    public function markAsVerified(): bool
    {
        $this->is_verified = true;
        return $this->save();
    }

    /**
     * Create a new OTP for an identifier
     *
     * @param string $identifier Email or phone
     * @param string $type registration, password_reset, login
     * @param string $channel email or sms
     * @param int $expiryMinutes Expiry time in minutes (default 10)
     * @return self
     */
    public static function createOtp(
        string $identifier,
        string $type = 'registration',
        string $channel = 'email',
        int $expiryMinutes = 10
    ): self {
        // Delete old OTPs for this identifier and type
        self::where('identifier', $identifier)
            ->where('type', $type)
            ->where('is_verified', false)
            ->delete();

        // Create new OTP
        return self::create([
            'identifier' => $identifier,
            'otp' => self::generateCode(),
            'type' => $type,
            'channel' => $channel,
            'expires_at' => now()->addMinutes($expiryMinutes),
        ]);
    }

    /**
     * Verify OTP for an identifier
     *
     * @param string $identifier
     * @param string $otp
     * @param string $type
     * @return bool
     */
    public static function verifyOtp(string $identifier, string $otp, string $type = 'registration'): bool
    {
        $otpRecord = self::where('identifier', $identifier)
            ->where('otp', $otp)
            ->where('type', $type)
            ->where('is_verified', false)
            ->first();

        if (!$otpRecord || $otpRecord->isExpired()) {
            return false;
        }

        return $otpRecord->markAsVerified();
    }
}
