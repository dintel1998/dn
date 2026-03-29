<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'lesson_id',
        'certificate_number',
        'issue_date',
        'expiry_date',
        'certificate_file',
        'type',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function isValid(): bool
    {
        if (!$this->expiry_date) {
            return true;
        }
        return $this->expiry_date->isFuture();
    }
}
