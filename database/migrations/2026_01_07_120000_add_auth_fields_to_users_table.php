<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to add authentication-related fields to users table
 * - phone: For phone number login
 * - is_verified: Track if user verified their OTP
 * - google_id, facebook_id: For OAuth login
 * - avatar: Store OAuth profile picture
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Phone number for login and SMS OTP
            $table->string('phone', 20)->nullable()->unique()->after('email');
            
            // Email verification timestamp (Laravel default)
            // Already exists as email_verified_at
            
            // Track if account is verified via OTP
            $table->boolean('is_verified')->default(false)->after('password');
            
            // OAuth provider IDs
            $table->string('google_id')->nullable()->unique()->after('is_verified');
            $table->string('facebook_id')->nullable()->unique()->after('google_id');
            
            // OAuth profile picture
            $table->string('avatar')->nullable()->after('facebook_id');
            
            // Remember token already exists in default users migration
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'is_verified',
                'google_id',
                'facebook_id',
                'avatar'
            ]);
        });
    }
};
