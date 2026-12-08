<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceCheck extends Model
{
    public const STATUS_COMPLIANT = 'compliant';
    public const STATUS_ATTENTION = 'attention_needed';
    public const STATUS_PENDING = 'pending';

    protected $fillable = [
        'title',
        'category',
        'status',
        'last_checked_at',
        'next_review_date',
        'remarks',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'last_checked_at' => 'date',
            'next_review_date' => 'date',
        ];
    }

    public function updatedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
