<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetTenantSessionCookie
{
    public function handle(Request $request, Closure $next)
    {
        $host = strtolower($request->getHost());

        $key = substr(hash('sha256', $host), 0, 16);

        config()->set('session.cookie', "sess_{$key}");

        return $next($request);
    }
}
