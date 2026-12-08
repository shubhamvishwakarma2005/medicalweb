<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockUpdate extends Model
{
    protected $fillable = [
        'medicine_id',
        'medicine_name_snapshot',
        'action',
        'previous_status',
        'new_status',
        'previous_quantity',
        'new_quantity',
        'notes',
        'updated_by',
    ];

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
