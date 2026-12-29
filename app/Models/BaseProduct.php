<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BaseProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'base_price',
        'base_image',
        'print_area',
        'is_active',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'print_area' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function availableVariants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->where('is_available', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Resolve print_area with safe defaults.
     *
     * @return array{top: float|int, left: float|int, width: float|int, height: float|int}
     */
    public function getNormalizedPrintAreaAttribute(): array
    {
        $area = is_array($this->print_area) ? $this->print_area : [];

        return [
            'top' => (float) ($area['top'] ?? 28),
            'left' => (float) ($area['left'] ?? 34),
            'width' => (float) ($area['width'] ?? 32),
            'height' => (float) ($area['height'] ?? 34),
        ];
    }

    /**
     * Return a matching image URL for a given color if a mockup file exists,
     * otherwise fall back to the product's base_image.
     */
    public function imagePathForColor(?string $colorName): string
    {
        if ($colorName) {
            $slugColor = Str::slug($colorName);
            $candidate = "images/products/{$this->category}-{$slugColor}.png";

            if (file_exists(public_path($candidate))) {
                return $candidate;
            }
        }

        return $this->base_image;
    }

    public function getImageUrlAttribute(): string
    {
        return asset($this->base_image);
    }
}
