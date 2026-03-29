<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClinicalCase extends Model
{
    use HasFactory;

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
        'clinical_images' => 'array',
        'radiographic_images' => 'array',
        'treatment_options' => 'array',
        'is_published' => 'boolean',
    ];

    const LEVEL_BEGINNER = 'beginner';
    const LEVEL_INTERMEDIATE = 'intermediate';
    const LEVEL_ADVANCED = 'advanced';

    const GENDER_MALE = 'male';
    const GENDER_FEMALE = 'female';
    const GENDER_OTHER = 'other';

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

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    public function getDiscussionsCountAttribute(): int
    {
        return $this->discussions()->where('is_approved', true)->count();
    }
}
