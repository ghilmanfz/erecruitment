<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * INTERVIEWS TABLE - Jadwal Wawancara
     * 
     * DECISIONS:
     * 
     * 1. Relation: 1 Application : Many Interviews
     *    - Kenapa many? Multi-stage interview (HR → Technical → User interview)
     *    - Alternative: 1:1 (simple, tapi kurang fleksibel)
     *    - **Pilih:** 1:many (future-proof)
     * 
     * 2. scheduled_at (timestamp):
     *    - Simpan di UTC (DB default)
     *    - Display di WIB: Carbon::parse($interview->scheduled_at)->timezone('Asia/Jakarta')
     *    - Format email: "Senin, 11 November 2024 pukul 14.30 WIB"
     * 
     * 3. duration (integer, menit):
     *    - Default 60 menit
     *    - Benefit: Tampilkan "14.30 - 15.30 WIB" di kalender
     *    - Validasi: Min 15 menit, max 180 menit (3 jam)
     * 
     * 4. location vs link (handle onsite & remote):
     *    - location: "Kantor Sudirman Lt. 5" (onsite)
     *    - link: "https://meet.google.com/abc-defg-hij" (remote)
     *    - Keduanya nullable, tapi minimal 1 harus diisi (validation di Form Request)
     * 
     * 5. type (enum):
     *    - hr, technical, user, final (stage interview)
     *    - Benefit: Filter "semua technical interview hari ini"
     *    - Display di kandidat: "Tahap 1: HR Interview"
     * 
     * 6. status (enum):
     *    - scheduled, completed, cancelled, no_show
     *    - scheduled → completed (after interview done, HR update status)
     *    - no_show → kandidat tidak datang (auto-reject application?)
     * 
     * 7. notes (text):
     *    - Catatan admin tentang interview ini
     *    - Contoh: "Kandidat terlambat 15 menit, tapi jawaban teknis bagus"
     *    - TIDAK visible ke kandidat (internal only)
     * 
     * 8. reminder_sent_at (nullable timestamp):
     *    - Track apakah reminder sudah dikirim (H-1 interview)
     *    - Scheduled job: Kirim reminder jika scheduled_at - 24 jam
     *    - Prevent spam: Cek WHERE reminder_sent_at IS NULL
     * 
     * 9. Interviewer tracking:
     *    - interviewer_ids (JSON array): [1, 5, 9] (user ID admin yang interview)
     *    - Alternative: Pivot table interviews_interviewers (overkill untuk MVP)
     *    - Display: "Pewawancara: John Doe, Jane Smith"
     * 
     * 10. Calendar integration (future):
     *    - Google Calendar API: Auto-create event saat interview dibuat
     *    - Send iCal attachment di email (kandidat bisa add to calendar)
     *    - TODO: GenerateICalEvent service
     */
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            
            // Relation
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            
            // Schedule
            $table->timestamp('scheduled_at'); // Waktu interview (UTC di DB, display WIB)
            $table->unsignedSmallInteger('duration')->default(60); // Menit
            
            // Location (onsite vs remote)
            $table->string('location')->nullable(); // "Kantor Sudirman Lt. 5"
            $table->string('link')->nullable(); // "https://meet.google.com/..."
            
            // Type & Status
            $table->enum('type', ['hr', 'technical', 'user', 'final'])->default('hr');
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            
            // Notes (internal, not visible to candidate)
            $table->text('notes')->nullable();
            
            // Interviewers (JSON array of user IDs)
            $table->json('interviewer_ids')->nullable(); // [1, 5, 9]
            
            // Notification tracking
            $table->timestamp('reminder_sent_at')->nullable(); // H-1 reminder
            $table->timestamp('invitation_sent_at')->nullable(); // Initial invitation
            
            // Metadata
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Admin yang buat
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('application_id'); // Get all interviews untuk 1 application
            $table->index('scheduled_at'); // Calendar view: "Interview hari ini"
            $table->index('status'); // Filter by status
            $table->index(['scheduled_at', 'status']); // Composite: "Interview scheduled untuk besok"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};
