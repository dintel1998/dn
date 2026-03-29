<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    protected $fillable = [
        'title',
        'company_name',
        'company_logo',
        'ad_type',
        'banner_image',
        'video_url',
        'target_url',
        'start_date',
        'end_date',
        'position',
        'impressions_limit',
        'current_impressions',
        'clicks_limit',
        'current_clicks',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'impressions_limit' => 'integer',
        'current_impressions' => 'integer',
        'clicks_limit' => 'integer',
        'current_clicks' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now());
    }

    public function scopeByPosition($query, $position)
    {
        return $query->where('position', $position);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('ad_type', $type);
    }

    public function incrementImpressions(): void
    {
        if ($this->impressions_limit && $this->current_impressions >= $this->impressions_limit) {
            return;
        }
        $this->increment('current_impressions');
    }

    public function incrementClicks(): void
    {
        if ($this->clicks_limit && $this->current_clicks >= $this->clicks_limit) {
            return;
        }
        $this->increment('current_clicks');
    }

    public function isActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $now = now();
        if ($this->start_date && $this->start_date > $now) {
            return false;
        }

        if ($this->end_date && $this->end_date < $now) {
            return false;
        }

        if ($this->impressions_limit && $this->current_impressions >= $this->impressions_limit) {
            return false;
        }

        if ($this->clicks_limit && $this->current_clicks >= $this->clicks_limit) {
            return false;
        }

        return true;
    }
}
