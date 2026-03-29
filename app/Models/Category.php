<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'parent_id',
        'level',
        'icon',
        'sort_order',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * العلاقات
     */
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * الحصول على جميع الفئات الفرعية بشكل متكرر
     */
    public function allChildren()
    {
        return $this->children()->with('allChildren')->get();
    }

    /**
     * نطاقات الاستعلام
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeParentCategories($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * إنشاء slug تلقائياً
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($category) {
            if (empty($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }
}
