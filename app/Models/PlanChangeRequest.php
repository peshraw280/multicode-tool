<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanChangeRequest extends Model
{
    protected $fillable = [
        'user_id',
        'current_plan',
        'target_plan',
        'status',
        'amount',
        'currency',
        'payment_method',
        'payment_code',
        'reference',
        'receipt_path',
        'user_note',
        'reviewed_by',
        'reviewed_at',
        'approved_at',
        'rejected_reason',
        'submitted_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
