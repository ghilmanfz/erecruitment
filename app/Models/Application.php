<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Application Model - Lamaran Kandidat
 * 
 * DECISIONS:
 * 1. screening_answers JSON array (store question + answer pair)
 * 2. cv_file_id foreign key ke FileAsset (support multiple versions future)
 * 3. status_changed_at & status_changed_by untuk audit trail
 * 4. SoftDeletes (jika kandidat withdraw, tetap ada record untuk analytics)
 */
class Application extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'job_listing_id',
        'screening_answers',
        'cover_letter',
        'cv_file_id',
        'cv_url',
        'status',
        'status_changed_at',
        'status_changed_by',
    ];

    protected $casts = [
        'status' => ApplicationStatus::class,
        'screening_answers' => 'array',
        'status_changed_at' => 'datetime',
    ];

    // ==================== RELATIONSHIPS ====================

    /**
     * Kandidat yang melamar
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lowongan yang dilamar
     */
    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    /**
     * File CV yang di-upload
     */
    public function cvFile(): BelongsTo
    {
        return $this->belongsTo(FileAsset::class, 'cv_file_id');
    }

    /**
     * Admin yang terakhir mengubah status
     */
    public function statusChanger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_changed_by');
    }

    /**
     * Interview schedules untuk aplikasi ini
     */
    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    /**
     * Notes dari HR/Admin
     */
    public function notes(): HasMany
    {
        return $this->hasMany(ApplicationNote::class);
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Filter by status
     */
    public function scopeStatus($query, ApplicationStatus|string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: Applications for specific job
     */
    public function scopeForJob($query, int $jobListingId)
    {
        return $query->where('job_listing_id', $jobListingId);
    }

    // ==================== METHODS ====================

    /**
     * Check apakah status bisa transisi ke target status
     * 
     * FSM: Finite State Machine validation
     */
    public function canTransitionTo(ApplicationStatus|string $targetStatus): bool
    {
        $currentStatus = $this->status instanceof ApplicationStatus 
            ? $this->status->value 
            : $this->status;
        
        $targetStatusValue = $targetStatus instanceof ApplicationStatus 
            ? $targetStatus->value 
            : $targetStatus;

        // Withdrawn bisa dari mana saja (kandidat cancel)
        if ($targetStatusValue === 'withdrawn') {
            return true;
        }

        // Rejected bisa dari mana saja (admin reject)
        if ($targetStatusValue === 'rejected') {
            return true;
        }

        // Valid transitions (FSM)
        $validTransitions = [
            'pending' => ['screening', 'rejected', 'withdrawn'],
            'screening' => ['interview_scheduled', 'rejected', 'withdrawn'],
            'interview_scheduled' => ['interview_done', 'rejected', 'withdrawn'],
            'interview_done' => ['accepted', 'rejected', 'withdrawn'],
            'accepted' => [], // Terminal state
            'rejected' => [], // Terminal state
            'withdrawn' => [], // Terminal state
        ];

        return in_array($targetStatusValue, $validTransitions[$currentStatus] ?? []);
    }

    /**
     * Update status dengan validation FSM
     */
    public function updateStatus(ApplicationStatus|string $newStatus, ?int $changedBy = null): bool
    {
        if (!$this->canTransitionTo($newStatus)) {
            return false;
        }

        $this->status = $newStatus;
        $this->status_changed_at = now();
        $this->status_changed_by = $changedBy ?? auth()->id();
        
        return $this->save();
    }
}
