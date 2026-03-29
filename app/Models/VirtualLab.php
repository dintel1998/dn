<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VirtualLab extends Model
{
    protected $table = 'virtual_lab';

    protected $fillable = [
        'title',
        'description',
        'tooth_type',
        'procedure_type',
        'difficulty',
        'simulation_file',
        'instructions',
        'estimated_time',
        'is_published',
    ];

    protected $casts = [
        'estimated_time' => 'integer',
        'is_published' => 'boolean',
    ];

    public function simulationProgresses(): HasMany
    {
        return $this->hasMany(SimulationProgress::class, 'simulation_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty', $level);
    }
}
