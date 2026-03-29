<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subscription extends Model
{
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
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'features' => 'array',
        'max_videos_per_month' => 'integer',
        'max_simulations' => 'integer',
        'has_certificate' => 'boolean',
        'has_live_sessions' => 'boolean',
        'live_sessions_count' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function userSubscriptions(): HasMany
    {
        return $this->hasMany(User::class, 'subscription_type', 'name');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getMonthlyPriceAttribute($value)
    {
        return number_format($value, 2);
    }

    public function getYearlyPriceAttribute($value)
    {
        return number_format($value, 2);
    }
}
