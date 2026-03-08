<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'login_at',
        'logout_at',
        'status',
    ];

    protected $casts = [
        'login_at' => 'datetime',
        'logout_at' => 'datetime',
    ];

    public $timestamps = false;

    /**
     * Get the user that this login log belongs to
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status display text
     */
    public function getStatusDisplay(): string
    {
        return match ($this->status) {
            'success' => 'Successful Login',
            'failed' => 'Failed Login Attempt',
            'suspicious' => 'Suspicious Activity',
            default => ucfirst($this->status),
        };
    }
}
