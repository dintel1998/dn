<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveSession extends Model
{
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
        'duration' => 'integer',
        'max_attendees' => 'integer',
        'current_attendees' => 'integer',
        'is_free' => 'boolean',
        'is_recorded' => 'boolean',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(SessionRegistration::class);
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function scopeLive($query)
    {
        return $query->where('status', 'live');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function hasAvailableSeats(): bool
    {
        return $this->current_attendees < $this->max_attendees;
    }
}
