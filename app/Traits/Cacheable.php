<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

trait Cacheable
{
    public static function bootCacheable(): void
    {
        static::saved(function (Model $model): void {
            static::clearModelCaches();
        });

        static::deleted(function (Model $model): void {
            static::clearModelCaches();
        });
    }

    public static function clearModelCaches(): void
    {
        $keys = method_exists(static::class, 'cacheKeysToClear')
            ? static::cacheKeysToClear()
            : ['news_portal.homepage', 'news_portal.nav_categories', 'news_portal.breaking_ticker'];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}
