<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * OTP_CODES TABLE - Security Critical
     * 
     * DECISIONS & RATIONALE:
     * 
     * 1. code_hash (bukan code plaintext):
     *    - Gunakan hash_hmac('sha256', $code, config('app.key'))
     *    - Jika DB breach → attacker tidak dapat OTP plaintext
     *    - Trade-off: Tidak bisa "lihat OTP" untuk debug → HARUS kirim ulang (ini justru fitur)
     * 
     * 2. expires_at (timestamp):
     *    - Default 5 menit dari sekarang
     *    - Balance: Cukup waktu untuk user cek email, tapi minimize window untuk brute force
     *    - Index untuk cleanup job (DELETE WHERE expires_at < NOW())
     * 
     * 3. attempts (integer):
     *    - Max 5 percobaan salah
     *    - Setelah 5x salah → OTP auto-invalidate (set used_at)
     *    - Prevent brute force (6 digit = 1 juta kemungkinan, 5 attempts = 0.0005% chance)
     * 
     * 4. used_at (nullable timestamp):
     *    - Single-use OTP (prevent replay attack)
     *    - Setelah verify sukses → set used_at = NOW()
     *    - Validasi: WHERE used_at IS NULL
     * 
     * 5. user_id vs email:
     *    - Pakai email (bukan user_id) karena OTP request bisa sebelum user terdaftar
     *    - Untuk register flow: email → OTP → create user
     *    - Untuk login flow: email (user exist) → OTP → verify
     * 
     * 6. ip_address (opsional):
     *    - Track IP untuk rate limiting per IP + email
     *    - Detect abuse (1 IP request OTP ke 100 email berbeda)
     * 
     * 7. Cleanup strategy:
     *    - Scheduled job: php artisan otp:cleanup (setiap jam)
     *    - DELETE WHERE expires_at < NOW() - 1 DAY (keep 1 hari untuk audit)
     */
    public function up(): void
    {
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();
            
            // Target (email, bisa belum terdaftar)
            $table->string('email')->index(); // Index untuk cepat cari by email
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); // Set setelah user register
            
            // OTP data (HASHED, bukan plaintext)
            $table->string('code_hash', 64); // SHA256 = 64 char hex
            $table->timestamp('expires_at')->index(); // Index untuk cleanup job
            
            // Security: Attempt limit & single-use
            $table->unsignedTinyInteger('attempts')->default(0); // Max 5
            $table->timestamp('used_at')->nullable(); // NULL = belum dipakai
            
            // Audit trail
            $table->string('ip_address', 45)->nullable(); // IPv4 atau IPv6
            $table->string('user_agent')->nullable();
            
            $table->timestamps();
            
            // Composite index: Cari OTP valid untuk email tertentu
            $table->index(['email', 'expires_at', 'used_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};
