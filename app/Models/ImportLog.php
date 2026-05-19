<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'filename',
        'rows_processed',
        'rows_success',
        'rows_failed',
        'duplicates_action',
        'status',
        'started_at',
        'completed_at',
        'notes',
        'error_message',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'notes' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
