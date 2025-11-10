<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * OTP Code Notification
 * 
 * Kirim kode OTP 6-digit ke kandidat via Email (dan WhatsApp jika enabled)
 * 
 * CRITICAL SECURITY:
 * - JANGAN log OTP code ke file/console
 * - Email harus plain text + HTML
 * - Instruksi jelas: 5 menit expiry
 */
class OtpCodeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public string $otpCode;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $otpCode)
    {
        $this->otpCode = $otpCode;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['mail'];
        
        // TODO: Tambahkan WhatsApp channel jika enabled
        // if (config('services.whatsapp.enabled', false)) {
        //     $channels[] = \App\Notifications\Channels\WhatsAppChannel::class;
        // }
        
        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode OTP Login - E-Recruitment PT A')
            ->greeting('Halo' . ($notifiable->name ? ' ' . $notifiable->name : '') . '!')
            ->line('Anda menerima email ini karena kami menerima permintaan login untuk akun Anda.')
            ->line('**Kode OTP Anda:**')
            ->line('# ' . $this->otpCode)
            ->line('Kode ini akan kedaluwarsa dalam **5 menit**.')
            ->line('Jika Anda tidak meminta kode ini, abaikan email ini.')
            ->salutation('Terima kasih,<br>' . config('app.name'));
    }

    /**
     * Get the array representation of the notification.
     * 
     * Data ini akan disimpan ke notification_logs (HARUS mask OTP!)
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'otp_code',
            'otp' => '[REDACTED]', // NEVER log actual OTP!
            'email' => $this->maskEmail($notifiable->email),
            'expires_in_minutes' => 5,
        ];
    }
    
    /**
     * Mask email untuk privacy (PII protection)
     */
    protected function maskEmail(string $email): string
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1] ?? '';
        
        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));
        
        return $maskedName . '@' . $domain;
    }
}
