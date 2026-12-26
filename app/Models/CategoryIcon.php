<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryIcon extends Model
{
    protected $fillable = [
        'slug',
        'label',
        'svg_paths',
        'image_path',
        'is_default',
    ];

    protected $casts = [
        'svg_paths' => 'array',
        'is_default' => 'boolean',
    ];

    protected static ?array $requestCache = null;

    public static function resolveBySlug(?string $slug): ?self
    {
        if (static::$requestCache === null) {
            static::$requestCache = static::query()->get()->keyBy('slug')->all();
        }

        if ($slug && isset(static::$requestCache[$slug])) {
            return static::$requestCache[$slug];
        }

        return static::$requestCache['tool'] ?? null;
    }

    public static function clearRequestCache(): void
    {
        static::$requestCache = null;
    }
}
