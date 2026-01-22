<?php

namespace App\Http\Middleware;

use App\Models\ErrorLog;
use Closure;
use Throwable;

class ClientOriginalIpMiddleware
{
    public function handle($request, Closure $next): mixed
    {
        try {
            $cfIp = $request->server?->get('HTTP_CF_CONNECTING_IP') ?: $request->header('CF-Connecting-IP');

            $candidateIps = [];

            if ($cfIp) {
                $candidateIps[] = trim((string) $cfIp);
            }

            // Fallback: X-Forwarded-For may contain multiple IPs
            $xff = $request->server?->get('HTTP_X_FORWARDED_FOR');
            if ($xff) {
                foreach (explode(',', (string) $xff) as $ip) {
                    $candidateIps[] = trim($ip);
                }
            }

            // Pick first valid public IP; otherwise first valid IP
            $chosen = $this->pickBestIp($candidateIps);

            if ($chosen) {
                $request->server->set('REMOTE_ADDR', $chosen);
                $_SERVER['REMOTE_ADDR'] = $chosen;
            }
        } catch (Throwable $e) {
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'ClientOriginalIp',
                'error' => $e->getMessage(),
                'ip_address' => $request->ip(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return $next($request);
    }

    private function pickBestIp(array $ips): ?string
    {
        foreach ($ips as $ip) {
            if ($this->isValidPublicIp($ip)) {
                return $ip;
            }
        }

        foreach ($ips as $ip) {
            if ($this->isValidIp($ip)) {
                return $ip;
            }
        }

        return null;
    }

    private function isValidIp(?string $ip): bool
    {
        $ip = $ip ? trim($ip) : null;

        return $ip && filter_var($ip, FILTER_VALIDATE_IP) !== false;
    }

    private function isValidPublicIp(?string $ip): bool
    {
        $ip = $ip ? trim($ip) : null;

        return $ip && filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    }
}
