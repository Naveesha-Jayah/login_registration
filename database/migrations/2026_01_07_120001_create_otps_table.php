<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration for OTP (One-Time Password) storage
 * Stores OTP codes sent via email or SMS for verification
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('otps', function (Blueprint $table) {
            $table->id();
            
            // User identification - can be email or phone
            $table->string('identifier'); // email or phone number
            
            // OTP code (6 digits)
            $table->string('otp', 6);
            
            // Type of OTP: registration, password_reset, login
            $table->enum('type', ['registration', 'password_reset', 'login'])->default('registration');
            
            // Channel used: email or sms
            $table->enum('channel', ['email', 'sms'])->default('email');
            
            // Verification status
            $table->boolean('is_verified')->default(false);
            
            // Expiration time (default 10 minutes from creation)
            $table->timestamp('expires_at');
            
            $table->timestamps();
            
            // Indexes for faster lookups
            $table->index(['identifier', 'otp', 'is_verified']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otps');
    }
};
