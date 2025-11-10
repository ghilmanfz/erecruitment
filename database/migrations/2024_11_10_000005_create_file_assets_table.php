<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * FILE_ASSETS TABLE - Secure File Storage
     * 
     * DECISIONS:
     * 
     * 1. Centralized file management (vs direct path di application):
     *    - Semua file (CV, attachment) disimpan di satu tabel
     *    - Benefit: Tracking, quota management, audit trail
     *    - Trade-off: Extra join query (tapi worth it untuk security)
     * 
     * 2. disk (local, s3, etc):
     *    - Multiple storage driver support
     *    - Development: local
     *    - Production: S3 (scalable, backup otomatis)
     *    - Config: config/filesystems.php
     * 
     * 3. path vs full URL:
     *    - Simpan path relatif (bukan full URL)
     *    - Generate URL on-the-fly: Storage::disk($disk)->url($path)
     *    - Benefit: Jika ganti domain/CDN, tidak perlu update DB
     * 
     * 4. mime_type validation:
     *    - Simpan MIME dari upload (finfo_file)
     *    - Double-check: Extension vs MIME (prevent fake extension)
     *    - Contoh: file.pdf tapi MIME = image/jpeg → reject
     * 
     * 5. size (bytes):
     *    - Track total usage per user (quota 100MB per kandidat)
     *    - Display: human_readable (5242880 bytes = "5 MB")
     * 
     * 6. visibility (public, private):
     *    - CV = private (butuh authorization untuk download)
     *    - Logo perusahaan (jika ada) = public
     *    - S3: private ACL + presigned URL (expiry 10 menit)
     * 
     * 7. owner_id (polymorphic vs user_id):
     *    - **Pilih:** user_id (simple, semua file dimiliki User)
     *    - Alternatif polymorphic: Jika nanti ada file milik Application/Job
     * 
     * 8. checksum (optional):
     *    - MD5/SHA256 hash untuk detect duplicate
     *    - Prevent user upload same CV 10x (waste storage)
     *    - Deduplication: Jika hash sama, reuse file (save storage cost)
     * 
     * 9. download_count:
     *    - Track berapa kali file didownload (analytics)
     *    - Detect abuse (1 CV didownload 1000x → might be leaked)
     * 
     * 10. Security: Presigned URL strategy
     *    - Route: /files/{file}/download (signed route)
     *    - Controller: Check policy (user owns file OR admin)
     *    - S3: Generate temporary URL (10 menit expiry)
     *    - Local disk: Stream file via response()->download() (tidak expose path)
     */
    public function up(): void
    {
        Schema::create('file_assets', function (Blueprint $table) {
            $table->id();
            
            // Storage info
            $table->string('disk')->default('local'); // local, s3, etc
            $table->string('path'); // Relative path: "cvs/2024/11/abc123.pdf"
            $table->string('original_name'); // User's filename: "CV John Doe.pdf"
            
            // File metadata
            $table->string('mime_type'); // "application/pdf"
            $table->unsignedBigInteger('size'); // Bytes
            $table->string('extension', 10); // "pdf"
            
            // Security & access control
            $table->enum('visibility', ['public', 'private'])->default('private');
            $table->foreignId('owner_id')->constrained('users')->onDelete('cascade');
            
            // Optional: Deduplication & analytics
            $table->string('checksum', 64)->nullable(); // SHA256
            $table->unsignedInteger('download_count')->default(0);
            
            $table->timestamps();
            $table->softDeletes(); // GDPR: Soft delete, purge after 6 months
            
            // Indexes
            $table->index('owner_id'); // Cari semua file milik user
            $table->index('checksum'); // Deduplication check
            $table->index('created_at'); // Cleanup old files
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_assets');
    }
};
