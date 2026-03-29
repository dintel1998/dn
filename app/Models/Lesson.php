<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
        'is_free' => 'boolean',
        'view_count' => 'integer',
        'sort_order' => 'integer',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'attachments' => 'array',
        'duration' => 'integer',
    ];

    /**
     * العلاقات
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function threeDModels()
    {
        return $this->hasMany(ThreeDModel::class);
    }

    /**
     * نطاقات الاستعلام
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                    ->whereNotNull('published_at');
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function scopeLevel($query, $level)
    {
        return $query->where('required_level', $level);
    }

    public function scopeCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%");
        });
    }

    /**
     * زيادة عدد المشاهدات
     */
    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    /**
     * إنشاء slug تلقائياً
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($lesson) {
            if (empty($lesson->slug)) {
                $lesson->slug = Str::slug($lesson->title);
            }
        });
    }

    /**
     * الحصول على رابط الدرس
     */
    public function getUrlAttribute()
    {
        return route('lessons.show', $this->slug);
    }
}
