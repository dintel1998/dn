<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThreeDModel extends Model
{
    use HasFactory;

    protected $table = '3d_models';

    protected $fillable = [
        'title',
        'lesson_id',
        'model_file',
        'description',
        'thumbnail',
        'is_interactive',
    ];

    protected $casts = [
        'is_interactive' => 'boolean',
    ];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class, 'lesson_id');
    }
}
