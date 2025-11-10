<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * APPLICATIONS TABLE - Core Business Logic
     * 
     * DECISIONS:
     * 
     * 1. status (enum vs table):
     *    - **Pilih:** Enum di DB + PHP Enum class (type-safe)
     *    - Values: pending, screening, interview_scheduled, interview_done, accepted, rejected, withdrawn
     *    - Alternative: Status table (overkill untuk MVP, butuh jika status dynamic)
     * 
     * 2. screening_answers (JSON):
     *    - Format: {"Q1": "Answer 1", "Q2": "Answer 2"}
     *    - Index: JSON_EXTRACT di MySQL/PostgreSQL (search by keyword)
     *    - Validasi: Jumlah jawaban = jumlah screening_questions di Job
     * 
     * 3. cv_file_id (nullable):
     *    - Nullable karena kandidat bisa attach CV saat apply, atau link ke profil CV
     *    - Foreign key ke file_assets
     *    - Jika user delete CV di profil → application tetap punya reference (soft delete di file_assets)
     * 
     * 4. cv_url (opsional, jika user pakai external link):
     *    - Alternatif upload: LinkedIn PDF export, Google Drive link
     *    - Validasi: URL valid (filter_var FILTER_VALIDATE_URL)
     *    - Priority: cv_file_id > cv_url (jika keduanya ada, pakai file)
     * 
     * 5. cover_letter (text):
     *    - Optional, tapi recommended
     *    - Plain text (bukan HTML, prevent XSS)
     *    - Max 2000 karakter (validation di Form Request)
     * 
     * 6. Unique constraint (user_id, job_id):
     *    - User hanya bisa apply 1x per job
     *    - Prevent duplicate application
     *    - Error message: "Anda sudah melamar posisi ini"
     * 
     * 7. status_changed_at:
     *    - Track kapan terakhir status berubah
     *    - Untuk SLA monitoring: "Lamaran pending > 7 hari"
     *    - Update via Observer (ApplicationObserver@updated)
     * 
     * 8. status_changed_by:
     *    - Track admin yang ubah status (audit trail)
     *    - Nullable (status pertama = pending, auto-set saat apply, no changer)
     * 
     * 9. Soft delete:
     *    - User bisa "batalkan lamaran" (withdraw) → set status = withdrawn + soft delete
     *    - Admin masih bisa lihat (with trashed)
     *    - Hard delete: Never (audit & compliance)
     * 
     * 10. Score/Rating (future):
     *    - Column score (0-100) untuk ranking kandidat
     *    - TODO: AI scoring based on CV content
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            
            // Relations
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_listing_id')->constrained('job_listings')->onDelete('cascade');
            
            // Application data
            $table->json('screening_answers')->nullable(); // {"Q1": "Answer", "Q2": "Answer"}
            $table->text('cover_letter')->nullable();
            
            // CV attachment (either file OR URL)
            $table->foreignId('cv_file_id')->nullable()->constrained('file_assets')->onDelete('set null');
            $table->string('cv_url')->nullable(); // External link (Google Drive, etc)
            
            // Status tracking
            $table->enum('status', [
                'pending',              // Baru masuk
                'screening',            // Sedang direview HR
                'interview_scheduled',  // Interview sudah dijadwalkan
                'interview_done',       // Interview selesai, menunggu keputusan
                'accepted',             // Diterima
                'rejected',             // Ditolak
                'withdrawn'             // Kandidat batalkan sendiri
            ])->default('pending');
            
            $table->timestamp('status_changed_at')->nullable();
            $table->foreignId('status_changed_by')->nullable()->constrained('users')->onDelete('set null');
            
            // Metadata
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->unique(['user_id', 'job_listing_id']); // Prevent duplicate application
            $table->index('status'); // Filter by status (HR: "pending" saja)
            $table->index('created_at'); // Sort by newest first
            $table->index(['job_listing_id', 'status']); // Composite: "Aplikasi job X yang pending"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
