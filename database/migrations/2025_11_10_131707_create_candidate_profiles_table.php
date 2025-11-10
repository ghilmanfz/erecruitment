<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidate_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            
            // Personal Information
            $table->string('phone', 20)->nullable();
            $table->string('photo_path')->nullable(); // Profile photo
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            
            // Address
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('province', 100)->nullable();
            $table->string('postal_code', 10)->nullable();
            
            // Education (Latest/Highest)
            $table->string('education_level')->nullable(); // SMA, D3, S1, S2, S3
            $table->string('institution')->nullable(); // University/School name
            $table->string('major')->nullable(); // Jurusan
            $table->year('graduation_year')->nullable();
            $table->decimal('gpa', 3, 2)->nullable(); // IPK (0.00 - 4.00)
            
            // Work Experience
            $table->text('work_experience')->nullable(); // JSON array: [{company, position, start_date, end_date, description}]
            $table->integer('total_experience_months')->default(0); // Total experience in months
            
            // Skills
            $table->text('skills')->nullable(); // JSON array: ['PHP', 'Laravel', 'JavaScript']
            $table->text('languages')->nullable(); // JSON array: [{language: 'English', proficiency: 'Fluent'}]
            
            // Social Media & Portfolio
            $table->string('linkedin_url')->nullable();
            $table->string('portfolio_url')->nullable();
            
            // Additional
            $table->text('bio')->nullable(); // Short bio (max 500 chars)
            $table->boolean('is_complete')->default(false); // Profile completion status
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('city');
            $table->index('education_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidate_profiles');
    }
};
