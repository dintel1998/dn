<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_id',
        'title',
        'description',
        'video_url',
        'video_type',
        'thumbnail',
        'duration',
        'is_featured',
        'tags',
        'view_count',
        'is_published',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
    ];

    const TYPE_YOUTUBE = 'youtube';
    const TYPE_VIMEO = 'vimeo';
    const TYPE_UPLOADED = 'uploaded';

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    public function getEmbedUrlAttribute(): string
    {
        if ($this->video_type === self::TYPE_YOUTUBE) {
            $videoId = explode('v=', $this->video_url)[1] ?? '';
            $videoId = explode('&', $videoId)[0] ?? '';
            return "https://www.youtube.com/embed/{$videoId}";
        } elseif ($this->video_type === self::TYPE_VIMEO) {
            $videoId = rtrim(parse_url($this->video_url, PHP_URL_PATH), '/');
            return "https://player.vimeo.com/video/{$videoId}";
        }
        return $this->video_url;
    }
}
