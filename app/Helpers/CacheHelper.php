<?php

namespace App\Helpers;

use Closure;
use DateInterval;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CacheHelper
{
    /**
     * @var bool
     */
    private bool $cacheEnabled;

    /**
     * @var int
     */
    private int $ttl; // time to live

    /**
     * @var string
     */
    private string $currentCacheStore;

    public function __construct()
    {
        $this->ttl = config('cache.default_ttl');
        $this->cacheEnabled = config('cache.enabled');
        $this->currentCacheStore = config('cache.default');
    }

    /**
     * Get an item from the cache, or execute the given Closure and store the result.
     *
     * @param string $key
     * @param Closure $callback
     * @param array|string|null $tags
     * @param DateInterval|DateTimeInterface|int|null $ttl
     * @param bool $forceCache
     *
     * @return mixed
     */
    public function remember(
        string $key,
        Closure $callback,
        string|array|null $tags = null,
        DateInterval|DateTimeInterface|int|null $ttl = null,
        bool $forceCache = false
    ): mixed {
        if (is_null($ttl)) {
            $ttl = $this->ttl;
        }

        if (!$this->cacheEnabled && !$forceCache) {
            return $callback();
        }

        if (!blank($tags) && $this->isCacheTagsSupported()) {
            return Cache::tags($tags)->remember($key, $ttl, $callback);
        }

        if (is_array($tags)) {
            $keyPrefix = implode('-', array_filter($tags));
        } else {
            $keyPrefix = $tags;
        }

        if ($keyPrefix) {
            $key = "$keyPrefix:$key";
        }

        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Remove an key from the cache.
     *
     * @param string $key
     * @param array|string|null $tags
     *
     * @return bool
     */
    public function forget(string $key, string|array|null $tags = null): bool
    {
        if (!blank($tags) && $this->isCacheTagsSupported()) {
            Cache::tags($tags)->forget($key);
        }

        return Cache::forget($key);
    }

    /**
     * Remove and flush all items under the given tags .
     *
     * @param array|string $tags
     *
     * @return bool
     */
    public function flushTags(string|array $tags): bool
    {
        try {
            if (!$this->isCacheTagsSupported()) {
                return Cache::flush();
            }

            return Cache::tags($tags)->flush();
        } catch (Throwable $e) {
            report_error(['table_name' => 'cache_flush_tags'], $e);

            return false;
        }
    }

    /**
     * @param string $key
     *
     * @return bool
     */
    public function exists(string $key): bool
    {
        return !blank(Cache::get($key));
    }

    /**
     * @param string $key
     *
     * @return mixed
     */
    public function get(string $key): mixed
    {
        return Cache::get($key);
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param string|array|null $tags
     * @param DateInterval|DateTimeInterface|int|null $ttl
     *
     * @return bool
     */
    public function put(
        string $key,
        mixed $value,
        string|array|null $tags = null,
        DateInterval|DateTimeInterface|int|null $ttl = null,
    ): bool {
        if (!blank($tags) && $this->isCacheTagsSupported()) {
            return Cache::tags($tags)->put($key, $value, $ttl);
        }

        return Cache::put($key, $value, $ttl);
    }

    /**
     * Flush all items .
     *
     * @return bool
     */
    public function flush(): bool
    {
        return Cache::flush();
    }

    /**
     * Check if the current cache driver supported tags feature .
     *
     * @return bool
     */
    private function isCacheTagsSupported(): bool
    {
        return in_array($this->currentCacheStore, ['redis', 'memcached']);
    }
}
