<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CandidateProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'phone',
        'photo_path',
        'date_of_birth',
        'gender',
        'address',
        'city',
        'province',
        'postal_code',
        'education_level',
        'institution',
        'major',
        'graduation_year',
        'gpa',
        'work_experience',
        'total_experience_months',
        'skills',
        'languages',
        'linkedin_url',
        'portfolio_url',
        'bio',
        'is_complete',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'graduation_year' => 'integer',
        'gpa' => 'decimal:2',
        'total_experience_months' => 'integer',
        'work_experience' => 'array',
        'skills' => 'array',
        'languages' => 'array',
        'is_complete' => 'boolean',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted experience duration.
     */
    public function getExperienceDurationAttribute(): string
    {
        if ($this->total_experience_months === 0) {
            return 'Fresh Graduate';
        }

        $years = floor($this->total_experience_months / 12);
        $months = $this->total_experience_months % 12;

        $parts = [];
        if ($years > 0) {
            $parts[] = $years . ' tahun';
        }
        if ($months > 0) {
            $parts[] = $months . ' bulan';
        }

        return implode(' ', $parts);
    }

    /**
     * Calculate profile completion percentage.
     */
    public function getCompletionPercentageAttribute(): int
    {
        $fields = [
            'phone',
            'date_of_birth',
            'gender',
            'address',
            'city',
            'education_level',
            'institution',
            'major',
            'graduation_year',
            'skills',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }

        return round(($filled / count($fields)) * 100);
    }

    /**
     * Check if profile is complete enough to apply for jobs.
     */
    public function canApplyForJobs(): bool
    {
        return $this->is_complete || $this->completion_percentage >= 60;
    }
}