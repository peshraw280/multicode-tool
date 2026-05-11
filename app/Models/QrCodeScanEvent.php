<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QrCodeScanEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'qr_code_id',
        'scanned_at',
        'scan_date',
        'visitor_hash',
        'device_type',
        'locale',
        'country_code',
        'user_agent',
        'referrer',
        'ip_hash',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'scan_date' => 'date',
    ];

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QrCode::class);
    }
}
