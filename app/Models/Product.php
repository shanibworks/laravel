<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'compare_price',
        'cost_price',
        'sku',
        'stock_quantity',
        'low_stock_threshold',
        'category_id',
        'images',
        'attributes',
        'is_active',
        'is_featured',
        'weight',
        'width',
        'height',
        'length',
    ];

    protected function casts(): array
    {
        return [
            'price'            => 'decimal:2',
            'compare_price'    => 'decimal:2',
            'cost_price'       => 'decimal:2',
            'stock_quantity'   => 'integer',
            'low_stock_threshold' => 'integer',
            'images'           => 'array',
            'attributes'       => 'array',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'weight'           => 'decimal:2',
            'width'            => 'decimal:2',
            'height'           => 'decimal:2',
            'length'           => 'decimal:2',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Product $product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . uniqid();
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function wishlistItems(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function getDiscountedPriceAttribute(): ?float
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return $this->price;
        }
        return null;
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > 0) {
            return (int) round((1 - $this->price / $this->compare_price) * 100);
        }
        return null;
    }
}