<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * AUDIT_LOGS TABLE - Compliance & Security
     * 
     * DECISIONS:
     * 
     * 1. Purpose: Track semua perubahan penting untuk compliance
     *    - Contoh: "Admin X mengubah status aplikasi Y dari pending ke accepted"
     *    - Benefit: Audit trail untuk investigasi, legal evidence
     * 
     * 2. Polymorphic subject (what entity changed):
     *    - Application status change
     *    - Job publish/unpublish
     *    - User role change (candidate → admin)
     * 
     * 3. causer (who did the action):
     *    - Foreign key ke users
     *    - Nullable (untuk system-generated action, misal: auto-expire job)
     * 
     * 4. event (string):
     *    - "created", "updated", "deleted", "status_changed", "published"
     *    - Benefit: Filter by event type
     * 
     * 5. old_values & new_values (JSON):
     *    - Simpan before & after (diff)
     *    - Contoh: old: {"status": "pending"}, new: {"status": "accepted"}
     *    - Benefit: Rollback feature (restore old value)
     * 
     * 6. properties (JSON, extra metadata):
     *    - IP address, user agent, geo location (opsional)
     *    - Contoh: {"ip": "103.x.x.x", "user_agent": "Mozilla/5.0..."}
     * 
     * 7. Retention:
     *    - Permanent (tidak pernah dihapus, untuk compliance)
     *    - Archive ke cold storage setelah 1 tahun (cost optimization)
     * 
     * 8. Package recommendation: spatie/laravel-activitylog
     *    - **Pilih:** Custom audit log (lebih simple, tidak butuh semua fitur Spatie)
     *    - Alternative: Spatie jika butuh advanced filter, UI, dll
     * 
     * 9. PII consideration:
     *    - JANGAN log password, OTP, sensitive data
     *    - Mask email/phone di properties
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            
            // Who did the action
            $table->foreignId('causer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('causer_type')->nullable(); // User, System, API
            
            // What entity changed
            $table->morphs('subject'); // subject_type (Application, Job), subject_id
            
            // What happened
            $table->string('event'); // created, updated, deleted, status_changed
            $table->text('description')->nullable(); // Human-readable: "Status diubah dari pending ke accepted"
            
            // Data diff
            $table->json('old_values')->nullable(); // Before
            $table->json('new_values')->nullable(); // After
            
            // Extra metadata
            $table->json('properties')->nullable(); // IP, user agent, etc (masked)
            
            $table->timestamps(); // created_at = waktu action
            
            // Indexes (morphs() sudah auto-create index untuk subject_type & subject_id)
            $table->index('causer_id'); // Get all actions by user
            $table->index('event'); // Filter by event type
            $table->index('created_at'); // Sort by time
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
