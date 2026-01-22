<?php

namespace App\Traits\Repositories;

use App\Helpers\CacheHelper;
use App\Traits\Cacheable;
use Closure;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Exception;

trait CacheableRepository
{
    public function getTimeToLiveForCache(): mixed
    {
        return null;
    }

    public function findById(int|string|array|null $id, array $columns = ['*'], array $with = [], bool $exception = true): mixed
    {
        return $this->putToCache(
            key: $id,
            callback: fn () => parent::findById($id, $columns, $with, $exception)
        );
    }

    public function findBy(string $column, int|string|null $value, array $with = [], bool $exception = false): Model|null
    {
        return $this->putToCache(
            key: [$column, $value],
            callback: fn () => parent::findBy($column, $value, $with, $exception)
        );
    }

    public function getAll(array $columns = ['*'], array $with = []): Collection
    {
        $key = $this->generateCacheKey('all', $with);

        return $this->putToCache(
            key: $key,
            callback: fn () => parent::getAll($columns, $with)
        );
    }

    public function getAllPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator
    {
        $key = $this->generateCacheKey('all_paginated', $with);

        return $this->putToCache(
            key: $key,
            callback: fn () => parent::getAllPaginated($columns, $with)
        );
    }

    public function getAllLatest(?string $column = null, array $columns = ['*'], array $with = []): Collection|array
    {
        $key = $this->generateCacheKey('all_latest', $with);

        return $this->putToCache(
            key: $key,
            callback: fn () => parent::getAllLatest($column, $columns, $with)
        );
    }

    public function getAllLatestPaginated(?string $column = null, array $columns = ['*'], array $with = []): LengthAwarePaginator
    {
        $key = $this->generateCacheKey('all_latest_paginated', $with);

        return $this->putToCache(
            key: $key,
            callback: fn () => parent::getAllLatestPaginated($column, $columns, $with)
        );
    }

    public function findByTranslated(string $column, int|string|null $value, array $with = [], bool $exception = false): mixed
    {
        return $this->putToCache(
            key: [$column, $value, ...$this->getTranslatedCacheKeys()],
            callback: fn () => parent::findByTranslated($column, $value, $with, $exception)
        );
    }

    public function getAllTranslated(array $columns = ['*'], array $with = [], ?string $locale = null): Collection|array
    {
        $key = $this->generateCacheKey('all_translated', $with);

        return $this->putToCache(
            key: [$key, ...$this->getTranslatedCacheKeys($locale)],
            callback: fn () => parent::getAllTranslated($columns, $with, $locale)
        );
    }

    public function getAllTranslatedPaginated(array $columns = ['*'], array $with = []): LengthAwarePaginator
    {
        $key = $this->generateCacheKey('all_translated_paginated', $with);

        return $this->putToCache(
            key: [$key, ...$this->getTranslatedCacheKeys()],
            callback: fn () => parent::getAllTranslatedPaginated($columns, $with)
        );
    }

    private function getTranslatedCacheKeys(?string $locale = null): array
    {
        if ($locale) {
            return [$locale];
        }

        $locale = session('locale') ?? app()->getLocale();

        return [$locale];
    }

    public function getCacheKey(): string
    {
        $traitExists = array_key_exists(Cacheable::class, class_uses($this->getModelInstance()));

        if (!$traitExists) {
            throw new Exception(
                message: 'Cacheable trait not found in ' . class_basename($this->getModelInstance()).' model'
            );
        }

        return $this->getModelInstance()::getCacheKey();
    }

    private function generateCacheKey($key, $extras = null)
    {
        $siteIso = site_current()?->iso;

        if (!empty($extras)) {
            $suffix = implode('_', array_map(fn ($name) => strtolower(substr($name, 0, 4)), (array) $extras));
            $key .= '_and_' . $suffix;
        }

        if (!empty($siteIso)) {
            $key .= '_for_' . $siteIso;
        }

        return $key;
    }

    public function putToCache(string|array $key, Closure $callback, bool $forceCache = false): mixed
    {
        if (is_array($key)) {
            $key = implode('_', array_filter($key));
        }

        return resolve(CacheHelper::class)->remember(
            key: $key,
            callback: $callback,
            tags: $this->getCacheKey(),
            ttl: $this->getTimeToLiveForCache(),
            forceCache: $forceCache
        );
    }
}
