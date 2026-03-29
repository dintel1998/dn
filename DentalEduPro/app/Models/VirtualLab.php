<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VirtualLab extends Model
{
    use HasFactory;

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
        'is_published' => 'boolean',
    ];

    const LEVEL_BEGINNER = 'beginner';
    const LEVEL_INTERMEDIATE = 'intermediate';
    const LEVEL_ADVANCED = 'advanced';

    public function simulationProgress(): HasMany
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
