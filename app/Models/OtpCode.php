<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    /** @use HasFactory<\Database\Factories\OtpCodeFactory> */
    use HasFactory;

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'email',
        'user_id',
        'code_hash',
        'expires_at',
        'attempts',
        'used_at',
        'ip_address',
        'user_agent',
    ];

    /**
     * Attributes that should be cast
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'attempts' => 'integer',
    ];

    /**
     * Relationship: OTP belongs to User (nullable)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
