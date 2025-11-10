<?php

namespace App\Models;

use App\Enums\JobType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * JobListing Model - Lowongan Pekerjaan
 * 
 * DECISIONS:
 * 1. Renamed dari 'Job' ke 'JobListing' untuk avoid conflict dengan Laravel Queue Job model
 * 2. Slug auto-generate dari title (SEO-friendly URL)
 * 3. description Markdown-supported (convert ke HTML di Blade)
 * 4. screening_questions JSON array (max 5 pertanyaan)
 * 5. SoftDeletes (jika job dihapus, applications tetap exist)
 */
class JobListing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'job_type',
        'department',
        'salary_min',
        'salary_max',
        'is_published',
        'published_at',
        'closes_at',
        'screening_questions',
        'created_by',
    ];

    protected $casts = [
        'job_type' => JobType::class, // PHP Enum cast
        'salary_min' => 'integer',
        'salary_max' => 'integer',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'closes_at' => 'datetime',
        'screening_questions' => 'array', // JSON → PHP array
    ];

    // ==================== BOOT ====================

    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug from title saat create/update
        static::creating(function ($job) {
            if (empty($job->slug)) {
                $job->slug = Str::slug($job->title);
            }
        });

        static::updating(function ($job) {
            if ($job->isDirty('title')) {
                $job->slug = Str::slug($job->title);
            }
        });
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Admin yang membuat lowongan
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Semua aplikasi untuk lowongan ini
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Hanya job yang published
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->whereNotNull('published_at');
    }

    /**
     * Scope: Job yang masih open (belum closes_at atau closes_at > now)
     */
    public function scopeOpen($query)
    {
        return $query->where(function($q) {
            $q->whereNull('closes_at')
              ->orWhere('closes_at', '>', now());
        });
    }

    /**
     * Scope: Job yang sudah closed
     */
    public function scopeClosed($query)
    {
        return $query->whereNotNull('closes_at')
                     ->where('closes_at', '<=', now());
    }

    /**
     * Scope: Search by title, description, location, department
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('location', 'like', "%{$search}%")
              ->orWhere('department', 'like', "%{$search}%");
        });
    }

    // ==================== ACCESSORS ====================

    /**
     * Format salary range untuk display
     * 
     * Example: "Rp 10.000.000 - Rp 18.000.000"
     */
    public function getFormattedSalaryAttribute(): ?string
    {
        if (!$this->salary_min && !$this->salary_max) {
            return null;
        }

        if ($this->salary_min && $this->salary_max) {
            return 'Rp ' . number_format($this->salary_min, 0, ',', '.') . 
                   ' - Rp ' . number_format($this->salary_max, 0, ',', '.');
        }

        if ($this->salary_min) {
            return 'Dari Rp ' . number_format($this->salary_min, 0, ',', '.');
        }

        return 'Hingga Rp ' . number_format($this->salary_max, 0, ',', '.');
    }

    /**
     * Check if job masih open
     */
    public function isOpen(): bool
    {
        if (!$this->is_published) {
            return false;
        }

        if (!$this->closes_at) {
            return true; // Always open
        }

        return $this->closes_at->isFuture();
    }

    /**
     * Get application count
     */
    public function getApplicationCountAttribute(): int
    {
        return $this->applications()->count();
    }
}
