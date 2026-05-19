<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'event',
        'model_type',
        'model_id',
        'auditable_type',
        'auditable_id',
        'changes',
        'old_values',
        'new_values',
        'metadata',
        'checksum',
        'ip_address',
        'description',
    ];

    protected $casts = [
        'changes' => 'json',
        'old_values' => 'json',
        'new_values' => 'json',
        'metadata' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that performed this action
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get action display text
     */
    public function getActionDisplay(): string
    {
        return match ($this->action) {
            'POST' => 'Created',
            'PUT', 'PATCH' => 'Updated',
            'DELETE' => 'Deleted',
            default => ucfirst($this->action),
        };
    }

    /**
     * Get the changes as an array
     */
    public function getChangesArray(): array
    {
        return json_decode($this->changes, true) ?? [];
    }
}
