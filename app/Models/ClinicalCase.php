<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicalCase extends Model
{
    protected $table = 'clinical_cases';

    protected $fillable = [
        'title',
        'description',
        'patient_age',
        'patient_gender',
        'chief_complaint',
        'medical_history',
        'dental_history',
        'clinical_images',
        'radiographic_images',
        'diagnosis',
        'treatment_options',
        'recommended_treatment',
        'discussion',
        'created_by',
        'difficulty_level',
        'is_published',
        'view_count',
    ];

    protected $casts = [
        'patient_age' => 'integer',
        'clinical_images' => 'array',
        'radiographic_images' => 'array',
        'treatment_options' => 'array',
        'is_published' => 'boolean',
        'view_count' => 'integer',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(CaseDiscussion::class, 'case_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByDifficulty($query, $level)
    {
        return $query->where('difficulty_level', $level);
    }
}
