<?php

namespace App\Http\Middleware;

use App\Models\ErrorLog;
use Closure;
use Throwable;

class ClientOriginalIpMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next): mixed
    {
        try {
            $ipWithPort = $request->server?->get('HTTP_X_FORWARDED_FOR');
            if ($ipWithPort) {
                $ipAddress = head(explode(':', (string) $ipWithPort));
                if ($ipAddress) {
                    $request->server->set('REMOTE_ADDR', $ipAddress);
                    $_SERVER['REMOTE_ADDR'] = $ipAddress;
                }
            }
        } catch (Throwable $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'ClientOriginalIp',
                'error' => $e->getMessage() ?? null,
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return $next($request);
    }
}
