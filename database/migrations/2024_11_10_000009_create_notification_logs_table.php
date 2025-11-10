<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * NOTIFICATION_LOGS TABLE - Monitoring & Debugging
     * 
     * DECISIONS:
     * 
     * 1. Polymorphic relation (notifiable_type, notifiable_id):
     *    - Support multiple entity: User, Application, Interview
     *    - Contoh: OTP → User, Status change → Application
     *    - Query: $application->notificationLogs
     * 
     * 2. channel (email, whatsapp, sms):
     *    - Track per channel (different delivery rate)
     *    - Benefit: "WhatsApp delivery rate 95%, Email 80%"
     *    - Bisa add channel baru (SMS, Push notification) tanpa ubah schema
     * 
     * 3. type (string):
     *    - Identifier notifikasi: "otp_code", "application_status_changed", "interview_invitation"
     *    - Benefit: Filter "semua email OTP yang gagal"
     *    - Alternative: Enum (tapi kurang fleksibel jika banyak type)
     * 
     * 4. payload (JSON):
     *    - Simpan exact data yang dikirim
     *    - Contoh: {"otp": "123456", "email": "user@example.com"} ← JANGAN! (PII)
     *    - **HARUS mask:** {"otp": "[REDACTED]", "email": "us***@example.com"}
     *    - Benefit: Debugging (lihat kenapa email gagal terkirim)
     * 
     * 5. status (queued, sent, failed):
     *    - queued → Job masuk queue, belum executed
     *    - sent → Berhasil terkirim (SMTP 250 OK, WhatsApp message_id returned)
     *    - failed → Error (SMTP reject, WhatsApp API error)
     *    - Benefit: Monitoring delivery rate per channel
     * 
     * 6. error_message (nullable):
     *    - Simpan error jika failed
     *    - Contoh: "SMTP: 550 Mailbox not found", "WhatsApp: Invalid phone number format"
     *    - Benefit: Troubleshooting (kenapa gagal?)
     * 
     * 7. sent_at vs created_at:
     *    - created_at → Waktu job dibuat
     *    - sent_at → Waktu actual terkirim (bisa beda jika queue delay)
     *    - Metric: sent_at - created_at = delivery latency
     * 
     * 8. provider_message_id (opsional):
     *    - Email: Message-ID header
     *    - WhatsApp: wamid.xxxxx (untuk tracking delivery report)
     *    - Benefit: Trace ke provider log (Resend dashboard, Meta Business Manager)
     * 
     * 9. Retention policy:
     *    - Keep 90 hari (compliance & troubleshooting)
     *    - Cleanup job: DELETE WHERE created_at < NOW() - 90 DAYS
     *    - Archive: Export ke S3 (cold storage, untuk audit 1 tahun)
     * 
     * 10. PII Masking Strategy:
     *    - Email: us****@example.com (show first 2 + domain)
     *    - Phone: +6281*****789 (show country code + last 3 digit)
     *    - OTP: [REDACTED] (NEVER log actual OTP)
     *    - Name: J*** D** (initial only)
     */
    public function up(): void
    {
        Schema::create('notification_logs', function (Blueprint $table) {
            $table->id();
            
            // Polymorphic relation (what entity triggered this notification)
            $table->morphs('notifiable'); // notifiable_type, notifiable_id
            
            // Notification details
            $table->string('channel'); // email, whatsapp, sms
            $table->string('type'); // otp_code, application_status_changed, etc
            
            // Recipient (masked for privacy)
            $table->string('recipient')->nullable(); // us****@example.com, +6281*****789
            
            // Payload (MUST be masked, no PII)
            $table->json('payload')->nullable();
            
            // Delivery status
            $table->enum('status', ['queued', 'sent', 'failed'])->default('queued');
            $table->text('error_message')->nullable(); // Error detail jika failed
            
            // Provider tracking
            $table->string('provider_message_id')->nullable(); // Message-ID, wamid
            
            // Timestamps
            $table->timestamp('sent_at')->nullable(); // Actual delivery time
            $table->timestamps(); // created_at = queued time
            
            // Indexes (morphs() sudah auto-create index untuk notifiable_type & notifiable_id)
            $table->index('channel'); // Stats per channel
            $table->index('status'); // Filter failed notifications
            $table->index('created_at'); // Cleanup old logs
            $table->index(['channel', 'status', 'created_at']); // Composite: "Failed WhatsApp last 24h"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_logs');
    }
};
