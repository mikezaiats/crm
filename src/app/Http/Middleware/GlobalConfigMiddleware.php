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
        // Skip global config loading for health check routes
        if ($request->is('health/*')) {
            return $next($request);
        }
        
        config([
            'global_config' => array_merge(site_config()),
            'global_trans_config' => array_merge(trans_config())
        ]);

        return $next($request);
    }
}
