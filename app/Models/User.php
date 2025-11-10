<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

/**
 * User Model
 * 
 * CRITICAL DECISIONS:
 * 1. Implements FilamentUser → Kontrol akses Filament panel
 * 2. SoftDeletes → GDPR compliance (right to be forgotten)
 * 3. Password nullable → Kandidat OTP-only, Admin punya password
 * 4. Notifiable → Support Laravel Notification (Email, WhatsApp custom channel)
 */
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone_whatsapp',
        'domicile',
        'linkedin_url',
        'github_url',
        'bio',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================== FILAMENT ACCESS CONTROL ====================
    
    /**
     * Determine if user can access Filament panel
     * 
     * SECURITY CRITICAL:
     * Hanya role 'admin' yang bisa akses Filament
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    // ==================== RELATIONSHIPS ====================

    /**
     * Candidate's profile (one-to-one)
     */
    public function candidateProfile(): HasOne
    {
        return $this->hasOne(CandidateProfile::class);
    }

    /**
     * User's job applications
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * OTP codes sent to this user
     */
    public function otpCodes(): HasMany
    {
        return $this->hasMany(OtpCode::class);
    }

    /**
     * Files owned by this user (CVs, attachments)
     */
    public function files(): HasMany
    {
        return $this->hasMany(FileAsset::class, 'owner_id');
    }

    /**
     * Notification logs (polymorphic)
     */
    public function notificationLogs(): MorphMany
    {
        return $this->morphMany(NotificationLog::class, 'notifiable');
    }

    /**
     * Audit logs where this user is the causer
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'causer_id');
    }

    // ==================== SCOPES ====================

    /**
     * Scope: Only candidates
     */
    public function scopeCandidates($query)
    {
        return $query->where('role', 'candidate');
    }

    /**
     * Scope: Only admins
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope: Verified users (email_verified_at not null)
     */
    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    // ==================== ACCESSORS & MUTATORS ====================

    /**
     * Mask email untuk logging (PII protection)
     * 
     * Example: user@example.com → us***@example.com
     */
    public function getMaskedEmailAttribute(): string
    {
        $parts = explode('@', $this->email);
        $name = $parts[0];
        $domain = $parts[1] ?? '';
        
        $maskedName = substr($name, 0, 2) . str_repeat('*', max(0, strlen($name) - 2));
        
        return $maskedName . '@' . $domain;
    }

    /**
     * Mask phone untuk logging (PII protection)
     * 
     * Example: +6281234567890 → +6281*****890
     */
    public function getMaskedPhoneAttribute(): ?string
    {
        if (!$this->phone_whatsapp) {
            return null;
        }

        $phone = $this->phone_whatsapp;
        $length = strlen($phone);
        
        if ($length < 8) {
            return $phone; // Too short to mask
        }

        // Keep country code (+62) + last 3 digits
        return substr($phone, 0, 5) . str_repeat('*', $length - 8) . substr($phone, -3);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is candidate
     */
    public function isCandidate(): bool
    {
        return $this->role === 'candidate';
    }
    
    /**
     * Check if user has specific role (simple role check)
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
