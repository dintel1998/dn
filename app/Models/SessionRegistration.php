<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionRegistration extends Model
{
    protected $fillable = [
        'session_id',
        'user_id',
        'registered_at',
        'attended',
        'attended_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'attended' => 'boolean',
        'attended_at' => 'datetime',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(LiveSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeAttended($query)
    {
        return $query->where('attended', true);
    }

    public function scopeNotAttended($query)
    {
        return $query->where('attended', false);
    }
}
