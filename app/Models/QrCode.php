<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class QrCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'public_token',
        'type',
        'content',
        'settings',
        'is_archived',
        'scan_count',
        'unique_scan_count',
        'last_scanned_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_archived' => 'boolean',
        'scan_count' => 'integer',
        'unique_scan_count' => 'integer',
        'last_scanned_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scanEvents(): HasMany
    {
        return $this->hasMany(QrCodeScanEvent::class);
    }
}
