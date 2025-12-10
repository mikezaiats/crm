<?php

namespace App\Http\Controllers\Health;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class HealthController extends Controller
{
    // Liveness: PHP process is up.
    public function live(): Response
    {
        return response('OK', Response::HTTP_OK);
    }

    // Readiness: DB, cache, (optional) Redis, storage.
    public function ready(): Response
    {
        try {
            DB::select('SELECT 1');

            Cache::put('_ready', '1', 1);
            if (Cache::get('_ready') !== '1') {
                throw new RuntimeException('Cache read/write failed');
            }

            if ($this->shouldCheckRedis()) {
                $this->assertRedisPing();
            }

            $disk = (string) config('filesystems.default');
            $tmp = '_ready_' . uniqid('', true) . '.txt';
            if (!Storage::disk($disk)->put($tmp, now()->toISOString())) {
                throw new RuntimeException('Storage write failed');
            }
            Storage::disk($disk)->delete($tmp);

            return response('OK', Response::HTTP_OK);
        } catch (Throwable $e) {
            return response('NOT_READY: ' . $e->getMessage(), Response::HTTP_SERVICE_UNAVAILABLE);
        }
    }

    // Status: dependency results + small metrics.
    public function status(): JsonResponse
    {
        $t0 = microtime(true);
        $checks = $errors = [];
        $sessionDriver = (string) config('session.driver');
        $activeSessions = null;

        // DB
        try {
            DB::select('SELECT 1');
            $checks['rds_select'] = ['ok' => true];
        } catch (Throwable $e) {
            $checks['rds_select'] = ['ok' => false, 'error' => $e->getMessage()];
            $errors[] = 'rds_select';
        }

        // Redis
        if ($this->shouldCheckRedis()) {
            try {
                $this->assertRedisPing();
                $checks['redis_ping'] = ['ok' => true];

                if ($sessionDriver === 'redis') {
                    [$cnt, $method] = $this->countRedisSessions();
                    $activeSessions = $cnt;
                    $checks['redis_sessions'] = ['ok' => $cnt !== null, 'count' => $cnt, 'method' => $method];
                } else {
                    $checks['redis_sessions'] = ['ok' => true, 'skipped' => true];
                }
            } catch (Throwable $e) {
                $checks['redis_ping'] = ['ok' => false, 'error' => $e->getMessage()];
                $errors[] = 'redis';
            }
        } else {
            $checks['redis'] = ['ok' => true, 'skipped' => true];
        }

        // Sessions for non-redis drivers
        if ($sessionDriver !== 'redis') {
            try {
                $mins = (int) config('session.lifetime', 120);
                if ($sessionDriver === 'database') {
                    $threshold = now()->subMinutes($mins)->timestamp;
                    $table = (string) config('session.table', 'sessions');
                    $activeSessions = DB::table($table)->where('last_activity', '>=', $threshold)->count();
                    $checks['sessions'] = [
                        'ok' => true,
                        'driver' => 'database',
                        'count' => $activeSessions
                    ];
                } elseif ($sessionDriver === 'file') {
                    [$cnt] = $this->countFileSessions($mins);
                    $activeSessions = $cnt;
                    $checks['sessions'] = ['ok' => $cnt !== null, 'driver' => 'file', 'count' => $cnt];
                } else {
                    $checks['sessions'] = ['ok' => true, 'skipped' => true, 'driver' => $sessionDriver];
                }
            } catch (Throwable $e) {
                $checks['sessions'] = ['ok' => false, 'driver' => $sessionDriver, 'error' => $e->getMessage()];
            }
        }

        // Cache
        try {
            Cache::put('_status', '1', 1);
            $checks['cache'] = ['ok' => Cache::get('_status') === '1'];
        } catch (Throwable $e) {
            $checks['cache'] = ['ok' => false, 'error' => $e->getMessage()];
            $errors[] = 'cache';
        }

        // Storage
        try {
            $disk = (string) config('filesystems.default');
            $tmp = '_status_' . uniqid('', true) . '.txt';
            if (!Storage::disk($disk)->put($tmp, now()->toISOString())) {
                throw new RuntimeException('Storage write failed');
            }
            Storage::disk($disk)->delete($tmp);
            $checks['storage'] = ['ok' => true];
        } catch (Throwable $e) {
            $checks['storage'] = ['ok' => false, 'error' => $e->getMessage()];
            $errors[] = 'storage';
        }

        $payload = [
            'status' => empty($errors) ? 'ok' : 'degraded',
            'time' => now()->toISOString(),
            'latency_ms' => round((microtime(true) - $t0) * 1000, 2),
            'app' => ['env' => app()->environment(), 'debug' => (bool) config('app.debug')],
            'php' => ['version' => PHP_VERSION, 'memory_usage_bytes' => memory_get_usage(true)],
            'dependencies' => $checks,
            'metrics' => ['active_sessions_estimate' => $activeSessions],
        ];

        return response()->json($payload, empty($errors) ? 200 : 206);
    }

    public function geoLocation(): ?object
    {
        return geo_location();
    }

    private function shouldCheckRedis(): bool
    {
        return in_array(config('session.driver'), ['redis'], true)
            || in_array(config('cache.default'), ['redis'], true);
    }

    private function assertRedisPing(): void
    {
        $pong = null;

        try {
            // Works for both PhpRedis and Predis via Laravel's Redis connection
            $pong = Redis::command('PING');
        } catch (Throwable) {
            // ignore
        }
        $ok = is_string($pong) ? stripos($pong, 'PONG') !== false : (bool) $pong;
        if (!$ok) {
            throw new RuntimeException('Redis PING failed');
        }
    }

    // Count sessions using SCAN via Redis facade. Returns [count|null, 'SCAN'|'KEYS']
    private function countRedisSessions(): array
    {
        // Laravel uses prefix, no colon required, but safe either way
        $prefix = (string) config('session.prefix');
        $pattern = rtrim($prefix, ':') . ':*';
        $cursor = '0';
        $count = 0;

        try {
            do {
                $resp = Redis::command('SCAN', [$cursor, 'MATCH', $pattern, 'COUNT', 1000]);
                // Both clients return: [$nextCursor, $keys]
                $cursor = is_array($resp) && isset($resp[0]) ? (string) $resp[0] : '0';
                $keys = is_array($resp) && isset($resp[1]) && is_array($resp[1]) ? $resp[1] : [];
                $count += count($keys);
            } while ($cursor !== '0');

            return [$count, 'SCAN'];
        } catch (Throwable) {
            try {
                $keys = Redis::command('KEYS', [$pattern]); // last resort

                return [is_array($keys) ? count($keys) : null, 'KEYS'];
            } catch (Throwable) {
                return [null, 'KEYS'];
            }
        }
    }

    private function countFileSessions(int $lifetimeMinutes): array
    {
        $dir = storage_path('framework/sessions');
        $threshold = time() - ($lifetimeMinutes * 60);

        if (!is_dir($dir) || !is_readable($dir)) {
            return [null];
        }

        $files = glob($dir . '/*') ?: [];
        $active = 0;
        foreach ($files as $f) {
            $mtime = is_file($f) ? @filemtime($f) : false;
            if ($mtime !== false && $mtime >= $threshold) {
                $active++;
            }
        }

        return [$active];
    }
}
