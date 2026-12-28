<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Pembuatan slug unik berbasis Eloquent (portabel MySQL & PostgreSQL).
 */
class Slug
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public static function unique(string $source, string $modelClass, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'konten';
        $slug = $base;
        $suffix = 2;

        while (self::exists($modelClass, $slug, $ignoreId)) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    /**
     * @param  class-string<Model>  $modelClass
     */
    private static function exists(string $modelClass, string $slug, ?int $ignoreId): bool
    {
        return $modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
