<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * CRITICAL DECISIONS:
     * 1. role enum: admin|candidate (simple RBAC, tidak pakai Spatie permission untuk MVP)
     * 2. phone_whatsapp: string (bukan integer, karena +62 prefix & leading zero)
     * 3. email unique: prevent duplicate registration
     * 4. soft deletes: GDPR compliance (right to be forgotten, tapi keep audit trail)
     * 5. timezone: UTC di DB (Laravel default), convert ke Asia/Jakarta di presentation layer
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            
            // Basic info
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable(); // Verifikasi via OTP pertama kali
            
            // Role-based access
            $table->enum('role', ['admin', 'candidate'])->default('candidate');
            
            // Candidate-specific fields (nullable untuk admin)
            $table->string('phone_whatsapp', 20)->nullable(); // Format: +628123456789
            $table->string('domicile')->nullable(); // Kota/Kabupaten
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->text('bio')->nullable(); // Short bio kandidat
            
            // Password NULL untuk kandidat (OTP-only), required untuk admin
            $table->string('password')->nullable();
            
            $table->rememberToken(); // Untuk "remember me" admin
            $table->timestamps();
            $table->softDeletes(); // GDPR: soft delete instead of hard delete
            
            // Indexes
            $table->index('role'); // Filter by role
            $table->index('email_verified_at'); // Cari user yang belum verify
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
