<?php

namespace App\Enums;

/**
 * Application Status Enum
 * 
 * CRITICAL DECISIONS:
 * 1. Gunakan PHP 8.1+ Enum (type-safe, better than string constants)
 * 2. Value = string (readable di DB query)
 * 3. Label = Bahasa Indonesia (untuk UI kandidat)
 * 4. Color = Badge color di Filament (visual indicator)
 * 
 * FLOW STATUS:
 * pending → screening → interview_scheduled → interview_done → accepted/rejected
 *                                          ↘ withdrawn (kandidat batal sendiri)
 * 
 * BUSINESS RULES:
 * - accepted & rejected = terminal state (tidak bisa diubah lagi)
 * - withdrawn = kandidat bisa batalkan kapan saja sebelum accepted/rejected
 * - interview_scheduled → interview_done (manual update oleh admin setelah interview selesai)
 */
enum ApplicationStatus: string
{
    case PENDING = 'pending';
    case SCREENING = 'screening';
    case INTERVIEW_SCHEDULED = 'interview_scheduled';
    case INTERVIEW_DONE = 'interview_done';
    case ACCEPTED = 'accepted';
    case REJECTED = 'rejected';
    case WITHDRAWN = 'withdrawn';

    /**
     * Label Bahasa Indonesia untuk UI
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Menunggu Review',
            self::SCREENING => 'Dalam Peninjauan',
            self::INTERVIEW_SCHEDULED => 'Interview Terjadwal',
            self::INTERVIEW_DONE => 'Interview Selesai',
            self::ACCEPTED => 'Diterima',
            self::REJECTED => 'Ditolak',
            self::WITHDRAWN => 'Dibatalkan',
        };
    }

    /**
     * Badge color untuk Filament
     * 
     * success = green
     * warning = yellow
     * danger = red
     * secondary = gray
     * primary = blue
     */
    public function color(): string
    {
        return match($this) {
            self::PENDING => 'secondary',           // Gray
            self::SCREENING => 'warning',            // Yellow
            self::INTERVIEW_SCHEDULED => 'primary',  // Blue
            self::INTERVIEW_DONE => 'info',          // Light blue
            self::ACCEPTED => 'success',             // Green
            self::REJECTED => 'danger',              // Red
            self::WITHDRAWN => 'secondary',          // Gray
        };
    }

    /**
     * Icon untuk Filament (Heroicons)
     */
    public function icon(): string
    {
        return match($this) {
            self::PENDING => 'heroicon-o-clock',
            self::SCREENING => 'heroicon-o-magnifying-glass',
            self::INTERVIEW_SCHEDULED => 'heroicon-o-calendar',
            self::INTERVIEW_DONE => 'heroicon-o-check-circle',
            self::ACCEPTED => 'heroicon-o-hand-thumb-up',
            self::REJECTED => 'heroicon-o-x-circle',
            self::WITHDRAWN => 'heroicon-o-arrow-uturn-left',
        };
    }

    /**
     * Apakah status ini terminal (tidak bisa diubah lagi)
     */
    public function isTerminal(): bool
    {
        return in_array($this, [self::ACCEPTED, self::REJECTED, self::WITHDRAWN]);
    }

    /**
     * Status yang bisa di-transisi dari status ini
     * 
     * @return array<ApplicationStatus>
     */
    public function allowedTransitions(): array
    {
        return match($this) {
            self::PENDING => [self::SCREENING, self::REJECTED, self::WITHDRAWN],
            self::SCREENING => [self::INTERVIEW_SCHEDULED, self::REJECTED, self::WITHDRAWN],
            self::INTERVIEW_SCHEDULED => [self::INTERVIEW_DONE, self::REJECTED, self::WITHDRAWN],
            self::INTERVIEW_DONE => [self::ACCEPTED, self::REJECTED, self::INTERVIEW_SCHEDULED], // Re-interview
            self::ACCEPTED, self::REJECTED, self::WITHDRAWN => [], // Terminal
        };
    }

    /**
     * Validasi apakah transisi valid
     */
    public function canTransitionTo(ApplicationStatus $newStatus): bool
    {
        return in_array($newStatus, $this->allowedTransitions());
    }
}
