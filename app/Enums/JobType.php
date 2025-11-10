<?php

namespace App\Enums;

/**
 * Job Type Enum
 */
enum JobType: string
{
    case FULL_TIME = 'full-time';
    case PART_TIME = 'part-time';
    case CONTRACT = 'contract';
    case INTERNSHIP = 'internship';

    public function label(): string
    {
        return match($this) {
            self::FULL_TIME => 'Penuh Waktu',
            self::PART_TIME => 'Paruh Waktu',
            self::CONTRACT => 'Kontrak',
            self::INTERNSHIP => 'Magang',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::FULL_TIME => 'success',
            self::PART_TIME => 'warning',
            self::CONTRACT => 'info',
            self::INTERNSHIP => 'secondary',
        };
    }
}
