<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionRegistration extends Model
{
    use HasFactory;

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
        return $this->belongsTo(LiveSession::class, 'session_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeAttended($query)
    {
        return $query->where('attended', true);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function markAsAttended(): void
    {
        $this->update([
            'attended' => true,
            'attended_at' => now(),
        ]);
    }
}
