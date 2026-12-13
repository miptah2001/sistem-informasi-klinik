<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'group',
        'label'
    ];

    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if(!$setting) return $default;

        return match($setting->type){
            'boolean' => (bool) $setting->value,
            'number' => (float) $setting->value,
            'image' => $setting->value ? asset('storage/' . $setting->value) : $default,
            default => $setting->value ?? $default,
        };
    }

    public static function set(string $key, $value, string $type = 'string', string $group = 'umum', string $label = null): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'type' => $type, 'group' => $group, 'label' => $label]
        );
    }
}
