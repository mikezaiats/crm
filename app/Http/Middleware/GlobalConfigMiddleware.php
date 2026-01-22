<?php

namespace App\Http\Middleware;

use Closure;

class GlobalConfigMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        config([
            'entity_config' => array_merge(site_config()),
            'entity_trans_config' => array_merge(trans_config())
        ]);

        return $next($request);
    }
}
