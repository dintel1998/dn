<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SimulationProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'simulation_id',
        'score',
        'completion_time',
        'steps_completed',
        'is_completed',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'steps_completed' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function simulation(): BelongsTo
    {
        return $this->belongsTo(VirtualLab::class, 'simulation_id');
    }

    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
