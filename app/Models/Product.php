<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'material',
        'care_instructions',
        'size_chart',
        'price',
        'discount_price',
        'weight_grams',
        'is_active',
        'is_featured',
        'sold_count',
    ];

    protected function casts(): array
    {
        return [
            'size_chart' => 'array',
            'price' => 'integer',
            'discount_price' => 'integer',
            'weight_grams' => 'integer',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sold_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_hidden', false)->latest();
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function effectivePrice(): int
    {
        if ($this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price) {
            return $this->discount_price;
        }

        return $this->price;
    }

    public function hasDiscount(): bool
    {
        return $this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price;
    }

    public function discountPercent(): ?int
    {
        if (! $this->hasDiscount() || $this->price <= 0) {
            return null;
        }

        return (int) round((($this->price - $this->discount_price) / $this->price) * 100);
    }

    public function totalStock(): int
    {
        if ($this->relationLoaded('variants')) {
            return (int) $this->variants->sum('stock');
        }

        return (int) $this->variants()->sum('stock');
    }

    public function isSoldOut(): bool
    {
        return $this->totalStock() <= 0;
    }

    public function primaryImageUrl(): string
    {
        $image = $this->relationLoaded('images')
            ? $this->images->first()
            : $this->images()->first();

        if (! $image) {
            return asset('images/products/placeholder.svg');
        }

        if (str_starts_with($image->image_path, 'http') || str_starts_with($image->image_path, '/')) {
            return $image->image_path;
        }

        return asset($image->image_path);
    }
}
