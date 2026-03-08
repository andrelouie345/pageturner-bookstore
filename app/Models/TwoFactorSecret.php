<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TwoFactorSecret extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'secret',
        'backup_codes',
        'confirmed_at',
    ];

    protected $casts = [
        'backup_codes' => 'json',
        'confirmed_at' => 'datetime',
    ];

    public $timestamps = true;

    /**
     * Get the user that this secret belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if this 2FA secret has been confirmed
     */
    public function isConfirmed(): bool
    {
        return $this->confirmed_at !== null;
    }

    /**
     * Mark this 2FA secret as confirmed
     */
    public function confirm(): bool
    {
        return $this->update(['confirmed_at' => now()]);
    }
}
