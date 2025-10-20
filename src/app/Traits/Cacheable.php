<?php

namespace App\Traits;

use App\Helpers\CacheHelper;
use App\Models\TranslationModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

trait Cacheable
{
    public static function clearCache(): void
    {
        resolve(CacheHelper::class)->flushTags(static::getCacheKey());
    }

    public static function getCacheKey(): string
    {
        return Str::of(class_basename(static::class))
            ->plural()
            ->snake()
            ->lower()
            ->toString();
    }

    protected static function bootCacheable(): void
    {
        $clearCache = fn () => static::clearCache();

        static::created($clearCache);
        static::updated($clearCache);
        static::deleted($clearCache);
    }

    public static function getAllCached(string $orderBy = 'id'): Collection
    {
        $locale = session('locale') ?? app()->getLocale();

        $cacheKey = static::getCacheKey();

        return resolve(CacheHelper::class)->remember(
            key: "$cacheKey:$locale:all",
            callback: function () use ($locale, $orderBy) {
                $with = [];

                $isTranslatableModel = static::isTranslatableModel();

                if ($isTranslatableModel) {
                    $with[] = 'translations';
                }

                $models = static::query()->orderBy($orderBy)->with($with)->get();

                if ($isTranslatableModel) {
                    $models = static::getTranslatedContent($models, $locale)->sortBy($orderBy);
                }

                return $models;
            },
            tags: static::getCacheKey(),
        );
    }

    private static function isTranslatableModel(): bool
    {
        return array_key_exists(TranslationModel::class, class_parents(static::class));
    }
}
