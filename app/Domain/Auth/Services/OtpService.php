<?php

namespace App\Domain\Auth\Services;

use App\Models\OtpCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OtpCodeNotification;

/**
 * OTP Service - Core Authentication Logic
 * 
 * CRITICAL SECURITY:
 * 1. OTP hashed dengan HMAC-SHA256 (tidak tersimpan plaintext di DB)
 * 2. Expiry 5 menit (balance UX vs security)
 * 3. Max 5 attempts (prevent brute force, 6 digit = 1 juta kemungkinan)
 * 4. Single-use (set used_at setelah verify sukses)
 * 5. Rate limit handled di controller (3 request/5 min per email)
 */
class OtpService
{
    /**
     * Generate 6-digit OTP untuk email
     * 
     * @param string $email
     * @return string Plaintext OTP (untuk dikirim ke user, JANGAN di-log!)
     */
    public function generate(string $email): string
    {
        // Generate 6-digit random number (000000-999999)
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Revoke semua OTP aktif untuk email ini (prevent multiple active OTP)
        $this->revoke($email);
        
        // Hash OTP dengan HMAC-SHA256
        $hash = $this->hash($code);
        
        // Simpan ke database
        OtpCode::create([
            'email' => $email,
            'user_id' => User::where('email', $email)->value('id'), // NULL jika belum register
            'code_hash' => $hash,
            'expires_at' => Carbon::now()->addMinutes(config('auth.otp.expiry', 5)),
            'attempts' => 0,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
        
        return $code; // Return plaintext untuk dikirim ke user
    }
    
    /**
     * Hash OTP code dengan HMAC-SHA256
     * 
     * @param string $code
     * @return string 64-char hex hash
     */
    public function hash(string $code): string
    {
        return hash_hmac('sha256', $code, config('app.key'));
    }
    
    /**
     * Verify OTP code
     * 
     * @param string $email
     * @param string $code
     * @return bool True jika valid, False jika invalid/expired/max attempts
     */
    public function verify(string $email, string $code): bool
    {
        // Ambil OTP terbaru yang belum digunakan dan belum expired
        $otp = OtpCode::where('email', $email)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
        
        if (!$otp) {
            return false; // OTP tidak ada atau sudah expired
        }
        
        // Check max attempts (5x salah → auto-invalidate)
        if ($otp->attempts >= config('auth.otp.max_attempts', 5)) {
            $otp->update(['used_at' => now()]); // Mark as used (invalidate)
            return false;
        }
        
        // Increment attempt counter
        $otp->increment('attempts');
        
        // Verify hash (constant-time comparison untuk prevent timing attack)
        $isValid = hash_equals($this->hash($code), $otp->code_hash);
        
        if ($isValid) {
            // Mark as used (single-use OTP)
            $otp->update(['used_at' => now()]);
            return true;
        }
        
        return false;
    }
    
    /**
     * Revoke (invalidate) semua OTP aktif untuk email
     * 
     * @param string $email
     * @return void
     */
    public function revoke(string $email): void
    {
        OtpCode::where('email', $email)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);
    }
    
    /**
     * Send OTP via Email (dan WhatsApp jika enabled)
     * 
     * @param string $email
     * @param string $code Plaintext OTP
     * @return void
     */
    public function send(string $email, string $code): void
    {
        $user = User::where('email', $email)->first();
        
        // Jika user belum ada, buat temporary object untuk notifikasi
        if (!$user) {
            $user = new User(['email' => $email, 'name' => 'Calon Kandidat']);
        }
        
        // Send notification (akan dikirim via Email + WhatsApp channel jika configured)
        $user->notify(new OtpCodeNotification($code));
        
        // DEVELOPMENT MODE: Tampilkan OTP di browser jika MAIL_MAILER=log
        if (config('mail.default') === 'log') {
            session()->flash('dev_otp', $code);
            session()->flash('dev_otp_email', $email);
            \Log::info("🔐 [DEV MODE] OTP Code for {$email}: {$code}");
        }
    }
    
    /**
     * Check apakah email memiliki OTP aktif (belum expired, belum used)
     * 
     * @param string $email
     * @return bool
     */
    public function hasActiveOtp(string $email): bool
    {
        return OtpCode::where('email', $email)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->exists();
    }
    
    /**
     * Get remaining time (seconds) untuk OTP aktif
     * 
     * @param string $email
     * @return int Detik tersisa, 0 jika tidak ada OTP aktif
     */
    public function getRemainingTime(string $email): int
    {
        $otp = OtpCode::where('email', $email)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();
        
        if (!$otp) {
            return 0;
        }
        
        return max(0, now()->diffInSeconds($otp->expires_at, false));
    }
}
