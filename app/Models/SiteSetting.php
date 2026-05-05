<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
        'type',
        'icon',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    public static function get(string $group, string $key, $default = null)
    {
        $setting = static::where('group', $group)->where('key', $key)->first();

        return $setting ? $setting->value : $default;
    }

    public static function getGroup(string $group): array
    {
        return static::where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    public static function getSocialLinks(): array
    {
        return static::where('group', 'social')
            ->whereNotNull('value')
            ->where('value', '!=', '""')
            ->where('value', '!=', '')
            ->get()
            ->map(fn ($setting) => [
                'platform' => $setting->key,
                'url' => $setting->value,
                'icon' => $setting->icon,
            ])
            ->toArray();
    }
}
