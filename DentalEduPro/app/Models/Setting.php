<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    const TYPE_TEXT = 'text';
    const TYPE_NUMBER = 'number';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_IMAGE = 'image';
    const TYPE_JSON = 'json';

    public function getValueAttribute($value)
    {
        if ($this->type === self::TYPE_BOOLEAN) {
            return (bool) $value;
        } elseif ($this->type === self::TYPE_NUMBER) {
            return (float) $value;
        } elseif ($this->type === self::TYPE_JSON) {
            return json_decode($value, true);
        }
        return $value;
    }

    public function scopeGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public static function getSetting(string $key, $default = null)
    {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function setSetting(string $key, $value, string $group = 'general', string $type = 'text'): void
    {
        self::updateOrCreate(
            ['key' => $key],
            [
                'value' => is_array($value) ? json_encode($value) : $value,
                'group' => $group,
                'type' => $type,
            ]
        );
    }
}
