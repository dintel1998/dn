<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price_monthly',
        'price_yearly',
        'features',
        'max_videos_per_month',
        'max_simulations',
        'has_certificate',
        'has_live_sessions',
        'live_sessions_count',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'features' => 'array',
        'has_certificate' => 'boolean',
        'has_live_sessions' => 'boolean',
        'is_active' => 'boolean',
    ];

    const NAME_FREE = 'free';
    const NAME_BASIC = 'basic';
    const NAME_PRO = 'pro';
    const NAME_INSTITUTIONAL = 'institutional';

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function getPriceAttribute(): float
    {
        // Default to monthly price
        return (float) $this->price_monthly;
    }
}
