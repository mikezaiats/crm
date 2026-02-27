<?php

namespace App\Http\Middleware;

use App\Helpers\CacheHelper;
use Closure;

class GlobalConfigMiddleware
{
    public function __construct(private readonly CacheHelper $cache)
    {
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $host = $request->getHost();
        $locale = app()->getLocale();

        $entityConfig = $this->cache->remember(
            key: "entity_config_{$host}",
            callback: fn () => array_merge(site_config()),
            tags: 'affiliate_website_configs',
            ttl: now()->addHour(),
        );

        $entityTransConfig = $this->cache->remember(
            key: "entity_trans_config_{$host}_{$locale}",
            callback: fn () => array_merge(trans_config()),
            tags: 'affiliate_website_translatable_configs',
            ttl: now()->addHour(),
        );

        config([
            'entity_config' => $entityConfig,
            'entity_trans_config' => $entityTransConfig,
        ]);

        return $next($request);
    }
}
