<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'base_product_id',
        'size',
        'color_name',
        'color_hex',
        'price_adjustment',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'price_adjustment' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    public function baseProduct(): BelongsTo
    {
        return $this->belongsTo(BaseProduct::class);
    }

    public function getFinalPriceAttribute(): float
    {
        return (float) ($this->baseProduct?->base_price ?? 0) + (float) $this->price_adjustment;
    }
}
