<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LiveSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'instructor_id',
        'session_date',
        'duration',
        'meeting_url',
        'recording_url',
        'max_attendees',
        'current_attendees',
        'required_level',
        'is_free',
        'is_recorded',
        'status',
    ];

    protected $casts = [
        'session_date' => 'datetime',
        'is_free' => 'boolean',
        'is_recorded' => 'boolean',
    ];

    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_LIVE = 'live';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    const LEVEL_BEGINNER = 'beginner';
    const LEVEL_INTERMEDIATE = 'intermediate';
    const LEVEL_ADVANCED = 'advanced';

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(SessionRegistration::class, 'session_id');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('session_date', '>', now())
                    ->where('status', self::STATUS_SCHEDULED);
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', [self::STATUS_SCHEDULED, self::STATUS_LIVE]);
    }

    public function isFull(): bool
    {
        return $this->current_attendees >= $this->max_attendees;
    }

    public function canAttend(): bool
    {
        return !$this->isFull() && $this->status === self::STATUS_SCHEDULED;
    }
}
