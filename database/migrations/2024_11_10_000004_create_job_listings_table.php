<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * JOB_LISTINGS TABLE - Lowongan Pekerjaan (renamed dari 'jobs' untuk avoid conflict dengan Laravel queue jobs table)
     * 
     * DECISIONS:
     * 
     * 1. slug (SEO-friendly URL):
     *    - Unique, auto-generate dari title: "backend-engineer-jakarta"
     *    - URL: /jobs/backend-engineer-jakarta (lebih baik dari /jobs/123)
     *    - Trade-off: Perlu update slug jika title berubah (handle di Observer)
     * 
     * 2. description (longText):
     *    - Support Markdown untuk formatting (bold, list, link)
     *    - Convert ke HTML di Blade: {!! Str::markdown($job->description) !!}
     *    - XSS protection: Laravel Purifier atau strip_tags selective
     * 
     * 3. job_type (enum vs string):
     *    - Enum di DB: Validasi di database level
     *    - Alternatif: string + validation di Form Request
     *    - **Pilih:** Enum di migration, PHP Enum di Model (type-safe)
     * 
     * 4. salary_min & salary_max (nullable):
     *    - Opsional (tidak semua job mencantumkan gaji)
     *    - Integer (dalam Rupiah): 5000000 = Rp 5.000.000
     *    - Display: number_format($job->salary_min, 0, ',', '.') . ' IDR'
     * 
     * 5. is_published (boolean):
     *    - Draft vs Published
     *    - Kandidat hanya lihat is_published = true
     *    - Admin bisa lihat semua (filter di Filament)
     * 
     * 6. closes_at (nullable):
     *    - Deadline lamaran
     *    - NULL = always open
     *    - Auto-hide job jika NOW() > closes_at (query scope)
     * 
     * 7. screening_questions (JSON):
     *    - Array of questions: ["Pengalaman kerja Anda?", "Kenapa tertarik?"]
     *    - Jawaban disimpan di applications.screening_answers (JSON)
     *    - Validasi: max 5 pertanyaan (prevent spam long form)
     * 
     * 8. created_by (track siapa yang buat job):
     *    - Foreign key ke users (admin yang buat)
     *    - Untuk audit trail: "Job dibuat oleh Admin A"
     */
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            
            // Basic info
            $table->string('title'); // "Backend Engineer"
            $table->string('slug')->unique(); // "backend-engineer-jakarta"
            $table->longText('description'); // Markdown-supported
            
            // Job details
            $table->string('location'); // "Jakarta" atau "Remote"
            $table->enum('job_type', ['full-time', 'part-time', 'contract', 'internship'])->default('full-time');
            $table->string('department')->nullable(); // "Engineering", "Marketing"
            
            // Salary (opsional)
            $table->unsignedBigInteger('salary_min')->nullable(); // Dalam Rupiah
            $table->unsignedBigInteger('salary_max')->nullable();
            
            // Publication
            $table->boolean('is_published')->default(false); // Draft vs Published
            $table->timestamp('published_at')->nullable(); // Waktu publish
            $table->timestamp('closes_at')->nullable(); // Deadline
            
            // Screening questions (JSON array)
            $table->json('screening_questions')->nullable(); // ["Question 1", "Question 2"]
            
            // Metadata
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade'); // Admin yang buat
            $table->timestamps();
            $table->softDeletes(); // Jika job dihapus, aplikasi tetap ada (audit)
            
            // Indexes
            $table->index('is_published'); // Kandidat filter by published
            $table->index('job_type'); // Filter by type
            $table->index('closes_at'); // Auto-hide job yang expired
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
