<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category_id',
        'content',
        'video_url',
        'video_type',
        'video_file',
        'duration',
        'thumbnail',
        'attachments',
        '3d_model_url',
        'is_free',
        'required_level',
        'view_count',
        'sort_order',
        'is_published',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'attachments' => 'array',
        'is_free' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    const LEVEL_BEGINNER = 'beginner';
    const LEVEL_INTERMEDIATE = 'intermediate';
    const LEVEL_ADVANCED = 'advanced';

    const VIDEO_TYPE_UPLOADED = 'uploaded';
    const VIDEO_TYPE_YOUTUBE = 'youtube';
    const VIDEO_TYPE_VIMEO = 'vimeo';

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }

    public function threeDModels(): HasMany
    {
        return $this->hasMany(ThreeDModel::class, 'lesson_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('required_level', $level);
    }

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }
}
