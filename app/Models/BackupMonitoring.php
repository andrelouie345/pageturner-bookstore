<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupMonitoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'status',
        'storage_disk',
        'backup_size',
        'backup_path',
        'details',
        'executed_at',
    ];

    protected $casts = [
        'details' => 'json',
        'executed_at' => 'datetime',
    ];
}
