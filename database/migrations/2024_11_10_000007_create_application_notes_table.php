<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * APPLICATION_NOTES TABLE - Internal Communication
     * 
     * DECISIONS:
     * 
     * 1. Purpose: Internal notes antar HR/admin (TIDAK visible ke kandidat)
     *    - Contoh: "Kandidat kurang pengalaman Java, tapi soft skill bagus"
     *    - Benefit: Kolaborasi tim HR tanpa CC email
     * 
     * 2. author_id (bukan user_id):
     *    - Clarity: "author" lebih jelas (yang nulis note) vs "user" (bisa kandidat/admin)
     *    - Foreign key ke users (admin saja yang bisa nulis)
     * 
     * 3. body (text vs longText):
     *    - Text (65K karakter) cukup untuk note
     *    - LongText jika butuh attachment/rich text (future: TipTap editor)
     * 
     * 4. is_private (future feature):
     *    - Private note: Hanya author yang bisa lihat
     *    - Shared note: Semua admin bisa lihat
     *    - Default: Shared (is_private = false)
     * 
     * 5. Notification (optional):
     *    - Jika note di-mention (@john), kirim notification ke John
     *    - TODO: Parse body untuk @mention, kirim in-app notification
     * 
     * 6. Soft delete:
     *    - Jika salah tulis, bisa delete (soft)
     *    - Audit trail tetap ada (compliance)
     */
    public function up(): void
    {
        Schema::create('application_notes', function (Blueprint $table) {
            $table->id();
            
            // Relations
            $table->foreignId('application_id')->constrained()->onDelete('cascade');
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade'); // Admin yang nulis
            
            // Content
            $table->text('body'); // Note content (plain text atau Markdown)
            
            // Optional: Privacy control
            $table->boolean('is_private')->default(false); // False = visible to all admins
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('application_id'); // Get all notes untuk 1 application
            $table->index('created_at'); // Sort by newest first
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_notes');
    }
};
