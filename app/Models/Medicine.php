<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medicine extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OUT_OF_STOCK = 'out_of_stock';

    protected $fillable = [
        'category_id',
        'medicine_name',
        'generic_name',
        'manufacturer',
        'pack_size',
        'price',
        'stock_quantity',
        'availability_status',
        'ptr',
        'ptc',
        'last_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'ptr' => 'decimal:2',
            'ptc' => 'decimal:2',
            'stock_quantity' => 'integer',
            'last_updated_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }

    public function stockUpdates(): HasMany
    {
        return $this->hasMany(StockUpdate::class, 'medicine_id')->latest();
    }

    public function isAvailable(): bool
    {
        return $this->availability_status === self::STATUS_AVAILABLE;
    }

    public function scopeFilter(Builder $query, ?string $search, ?string $categoryId, ?string $availability): Builder
    {
        return $query
            ->when($search, function (Builder $q) use ($search) {
                $term = '%' . trim($search) . '%';
                $q->where(function (Builder $inner) use ($term) {
                    $inner->where('medicine_name', 'like', $term)
                        ->orWhere('generic_name', 'like', $term)
                        ->orWhere('manufacturer', 'like', $term);
                });
            })
            ->when($categoryId, fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when(
                in_array($availability, [self::STATUS_AVAILABLE, self::STATUS_OUT_OF_STOCK], true),
                fn (Builder $q) => $q->where('availability_status', $availability)
            );
    }
}
