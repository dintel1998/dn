<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'product_type',
        'file_url',
        'thumbnail',
        'stock',
        'is_digital',
        'is_published',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'stock' => 'integer',
        'is_digital' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeDigital($query)
    {
        return $query->where('is_digital', true);
    }

    public function getFinalPriceAttribute(): string
    {
        if ($this->discount_price && $this->discount_price < $this->price) {
            return number_format($this->discount_price, 2);
        }
        return number_format($this->price, 2);
    }

    public function hasDiscount(): bool
    {
        return $this->discount_price && $this->discount_price < $this->price;
    }

    public function inStock(): bool
    {
        if ($this->is_digital) {
            return true;
        }
        return $this->stock > 0;
    }
}
