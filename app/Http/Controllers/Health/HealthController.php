<?php

namespace App\Http\Controllers\Health;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use RuntimeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

final class HealthController extends Controller
{
    /*
     LIVENESS
     - Must be FAST
     - Must not depend on DB/Redis/etc
     */
    public function live(Request $request): Response|JsonResponse
    {
        if ($this->wantsJson($request)) {
            return response()->json([
                'status' => 'ok',
                'time' => now()->toISOString(),
            ], 200);
        }

        return $this->promResponse([
            '# HELP ingot_health_live Liveness probe (1=alive)',
            '# TYPE ingot_health_live gauge',
            'ingot_health_live 1',
        ]);
    }

    /*
     READINESS
     - Return 200 if ready
     - Return 503 if NOT ready (K8s removes pod from Service endpoints)
     */
    public function ready(Request $request): Response|JsonResponse
    {
        $t0 = microtime(true);

        $deps = [];
        $failed = [];

        foreach ($this->readinessChecks() as $name => $fn) {
            [$ok, $info] = $this->runCheck($fn);
            $deps[$name] = array_merge(['ok' => $ok], $info);

            if (!$ok) {
                $failed[] = $name;
            }
        }

        $ready = empty($failed);
        $latencyMs = $this->msSince($t0);

        if ($this->wantsJson($request)) {
            return response()->json([
                'status' => $ready ? 'ok' : 'not_ready',
                'time' => now()->toISOString(),
                'latency_ms' => $latencyMs,
                'dependencies' => $deps,
                'message' => $ready ? 'OK' : ('NOT_READY: ' . implode(',', $failed)),
            ], $ready ? 200 : 503);
        }

        $labels = $this->appLabels();

        $lines = [];
        $lines[] = '# HELP ingot_health_ready Readiness (1=ready, 0=not ready)';
        $lines[] = '# TYPE ingot_health_ready gauge';
        $lines[] = $this->promLine('ingot_health_ready', $ready ? 1 : 0, $labels);

        $lines[] = '# HELP ingot_health_ready_latency_ms Readiness execution time in milliseconds';
        $lines[] = '# TYPE ingot_health_ready_latency_ms gauge';
        $lines[] = $this->promLine('ingot_health_ready_latency_ms', $latencyMs, $labels);

        $lines[] = '# HELP ingot_dependency_up Dependency check result (1=ok, 0=fail)';
        $lines[] = '# TYPE ingot_dependency_up gauge';

        foreach ($deps as $name => $info) {
            $ok = (int) (($info['ok'] ?? false) ? 1 : 0);
            $l = array_merge($labels, ['dependency' => (string) $name]);

            // keep low-cardinality labels
            if ($ok === 0 && isset($info['reason'])) {
                $l['reason'] = (string) $info['reason'];
            }

            $lines[] = $this->promLine('ingot_dependency_up', $ok, $l);
        }

        return $this->promResponse($lines);
    }

    /*
     STATUS
     - Operational info for monitoring
     - Prometheus should return 200 always (degraded via metrics)
     */
    public function status(Request $request): Response|JsonResponse
    {
        $t0 = microtime(true);

        $checks = [];
        $failed = [];

        foreach ($this->statusChecks() as $name => $fn) {
            [$ok, $info] = $this->runCheck($fn);
            $checks[$name] = array_merge(['ok' => $ok], $info);

            if (!$ok) {
                $failed[] = $name;
            }
        }

        $payload = [
            'status' => empty($failed) ? 'ok' : 'degraded',
            'time' => now()->toISOString(),
            'latency_ms' => $this->msSince($t0),

            'app' => [
                'name' => (string) config('app.name'),
                'env' => (string) app()->environment(),
                'debug' => (bool) config('app.debug'),
            ],

            'php' => [
                'version' => PHP_VERSION,
                'memory_usage_bytes' => memory_get_usage(true),
                'memory_peak_bytes' => memory_get_peak_usage(true),
            ],

            // On Ubuntu/K8s these populate. On Windows they will be null (fine).
            'system' => [
                'cpu' => $this->cpuMetrics(),
                'memory' => $this->memoryMetrics(),
            ],

            'dependencies' => $checks,
        ];

        if ($this->wantsJson($request)) {
            return response()->json($payload, empty($failed) ? 200 : 206);
        }

        $labels = $this->appLabels();

        $lines = [];
        $lines[] = '# HELP ingot_health_status Overall health (1=ok, 0=degraded)';
        $lines[] = '# TYPE ingot_health_status gauge';
        $lines[] = $this->promLine('ingot_health_status', empty($failed) ? 1 : 0, $labels);

        $lines[] = '# HELP ingot_health_status_latency_ms Status endpoint execution time in milliseconds';
        $lines[] = '# TYPE ingot_health_status_latency_ms gauge';
        $lines[] = $this->promLine('ingot_health_status_latency_ms', (float) ($payload['latency_ms'] ?? 0), $labels);

        $lines[] = '# HELP ingot_dependency_up Dependency check result (1=ok, 0=fail)';
        $lines[] = '# TYPE ingot_dependency_up gauge';

        foreach ($checks as $name => $info) {
            $ok = (int) (($info['ok'] ?? false) ? 1 : 0);
            $l = array_merge($labels, ['dependency' => (string) $name]);

            if ($ok === 0 && isset($info['reason'])) {
                $l['reason'] = (string) $info['reason'];
            }

            $lines[] = $this->promLine('ingot_dependency_up', $ok, $l);
        }

        // Active clients estimate (status only)
        if (isset($checks['active_clients']['count'])) {
            $lines[] = '# HELP ingot_active_clients_estimate Estimated active sessions in window';
            $lines[] = '# TYPE ingot_active_clients_estimate gauge';

            $driver = (string) ($checks['active_clients']['driver'] ?? config('session.driver'));
            $count = (int) ($checks['active_clients']['count'] ?? -1);

            $lines[] = $this->promLine('ingot_active_clients_estimate', $count, array_merge($labels, ['driver' => $driver]));
        }

        // PHP memory
        $lines[] = '# HELP ingot_php_memory_usage_bytes PHP process memory usage (bytes)';
        $lines[] = '# TYPE ingot_php_memory_usage_bytes gauge';
        $lines[] = $this->promLine('ingot_php_memory_usage_bytes', (int) ($payload['php']['memory_usage_bytes'] ?? 0), $labels);

        $lines[] = '# HELP ingot_php_memory_peak_bytes PHP process peak memory usage (bytes)';
        $lines[] = '# TYPE ingot_php_memory_peak_bytes gauge';
        $lines[] = $this->promLine('ingot_php_memory_peak_bytes', (int) ($payload['php']['memory_peak_bytes'] ?? 0), $labels);

        // System metrics
        $lines = array_merge($lines, $this->systemPromLines($payload, $labels));

        // PHP-FPM pool metrics
        $lines = array_merge($lines, $this->fpmPromLines($labels));

        return response(implode("\n", $lines) . "\n", 200)
          ->header('Content-Type', 'text/plain; version=0.0.4; charset=utf-8');
    }

    /*
     CHECK LISTS
     * Minimal checks needed to accept traffic.
     * - DB
     * - Cache store validity + RW
     * - Redis only if it is actively used by cache/session
     */
    private function readinessChecks(): array
    {
        $checks = [
            'db' => fn () => $this->checkDb(),
            'cache' => fn () => $this->checkCache(), // includes validation + RW
        ];

        if ($this->shouldCheckRedis()) {
            $checks['redis'] = fn () => $this->checkRedis();
        }

        return $checks;
    }

    /**
     * Additional info for monitoring / “inactive” signals.
     */
    private function statusChecks(): array
    {
        return array_merge(
            $this->readinessChecks(),
            [
                'active_clients' => fn () => $this->activeClientsInfo(),
            ]
        );
    }

    /*
     RUNNER (void OR array)
     */
    private function runCheck(callable $fn): array
    {
        try {
            $ret = $fn();

            return [true, is_array($ret) ? $ret : []];
        } catch (Throwable $e) {
            return [
                false,
                [
                    'reason' => $this->reasonCode($e),
                    'error' => $this->truncate($e->getMessage(), 300), // JSON only
                ],
            ];
        }
    }

    /*
     DEPENDENCY CHECKS
     */
    private function checkDb(): void
    {
        DB::selectOne('SELECT 1');
    }

    /**
     * Cache validation is important because Laravel might fallback silently.
     * This will FAIL if cache.default points to an undefined store (example: "log").
     */
    private function checkCache(): array
    {
        $default = (string) config('cache.default');
        $stores = (array) config('cache.stores', []);

        if ($default === '' | !array_key_exists($default, $stores)) {
            throw new RuntimeException("Cache store '{$default}' is not defined in config('cache.stores').");
        }

        // RW test
        $key = '_health:' . $default . ':' . bin2hex(random_bytes(8));
        Cache::put($key, '1', now()->addSeconds(5));

        if (Cache::get($key) !== '1') {
            throw new RuntimeException('Cache read/write failed');
        }

        Cache::forget($key);

        return ['store' => $default];
    }

    /**
     * We check Redis only when you actually use it (sometimes you do).
     */
    private function shouldCheckRedis(): bool
    {
        $cacheDefault = (string) config('cache.default');
        $sessionDriver = (string) config('session.driver');

        return $cacheDefault === 'redis' | $sessionDriver === 'redis';
    }

    private function checkRedis(): void
    {
        $pong = Redis::connection()->ping();
        if (!is_string($pong) | stripos($pong, 'PONG') === false) {
            throw new RuntimeException('Redis ping failed');
        }
    }

    /*
     ACTIVE CLIENTS (Status only)
     */
    private function activeClientsInfo(): array
    {
        return [
            'count' => $this->estimateActiveClients() ?? -1,
            'driver' => (string) config('session.driver'),
            'timeout' => (int) config('session.lifetime', 120),
        ];
    }

    private function estimateActiveClients(): ?int
    {
        $mins = (int) config('session.lifetime', 120);
        $driver = (string) config('session.driver');

        try {
            if ($driver === 'database') {
                return (int) DB::table((string) config('session.table', 'sessions'))
                  ->where('last_activity', '>=', now()->subMinutes($mins)->timestamp)
                  ->count();
            }

            if ($driver === 'file') {
                return $this->countFileSessions($mins);
            }

            // For redis sessions: do NOT SCAN in health endpoints (expensive).
            // Use status as "unknown" (-1) unless you implement a counter elsewhere.
            return null;
        } catch (Throwable) {
            return null;
        }
    }

    private function countFileSessions(int $mins): ?int
    {
        $path = storage_path('framework/sessions');
        if (!is_dir($path)) {
            return null;
        }

        $threshold = time() - ($mins * 60);
        $count = 0;

        foreach (glob($path . '/*') ?: [] as $file) {
            $mtime = @filemtime($file);
            if ($mtime !== false && $mtime >= $threshold) {
                $count++;
            }
        }

        return $count;
    }

    /*
     SYSTEM METRICS (Ubuntu/K8s)
     */
    private function cpuMetrics(): array
    {
        $load = function_exists('sys_getloadavg') ? sys_getloadavg() : null;

        return [
            'loadavg_1m' => is_array($load) ? ($load[0] ?? null) : null,
            'loadavg_5m' => is_array($load) ? ($load[1] ?? null) : null,
            'loadavg_15m' => is_array($load) ? ($load[2] ?? null) : null,
        ];
    }

    private function memoryMetrics(): array
    {
        $meminfo = $this->readLinuxMemInfo();

        return [
            'system_total_bytes' => $meminfo['MemTotal'] ?? null,
            'system_available_bytes' => $meminfo['MemAvailable'] ?? null,
            'system_free_bytes' => $meminfo['MemFree'] ?? null,
            'process_rss_bytes' => $this->readLinuxProcessRssBytes(),
        ];
    }

    private function readLinuxMemInfo(): array
    {
        $path = '/proc/meminfo';
        if (!is_readable($path)) {
            return [];
        }

        $out = [];
        foreach (file($path) as $line) {
            if (preg_match('/^(\w+):\s+(\d+)\s+kB$/', $line, $m)) {
                $out[$m[1]] = (int) $m[2] * 1024;
            }
        }

        return $out;
    }

    private function readLinuxProcessRssBytes(): ?int
    {
        $path = '/proc/self/status';
        if (!is_readable($path)) {
            return null;
        }

        foreach (file($path) as $line) {
            if (preg_match('/^VmRSS:\s+(\d+)\s+kB$/', $line, $m)) {
                return (int) $m[1] * 1024;
            }
        }

        return null;
    }

    private function systemPromLines(array $payload, array $labels): array
    {
        $lines = [];

        $sys = (array) ($payload['system'] ?? []);
        $cpu = (array) ($sys['cpu'] ?? []);
        $mem = (array) ($sys['memory'] ?? []);

        $lines[] = '# HELP ingot_system_loadavg System load average (Linux/K8s)';
        $lines[] = '# TYPE ingot_system_loadavg gauge';

        foreach (['loadavg_1m' => '1m', 'loadavg_5m' => '5m', 'loadavg_15m' => '15m'] as $k => $w) {
            $val = $cpu[$k] ?? null;
            if ($val !== null) {
                $lines[] = $this->promLine('ingot_system_loadavg', (float) $val, array_merge($labels, ['window' => $w]));
            }
        }

        $lines[] = '# HELP ingot_system_memory_bytes System memory fields (Linux/K8s)';
        $lines[] = '# TYPE ingot_system_memory_bytes gauge';

        foreach ([
            'system_total_bytes' => 'total',
            'system_available_bytes' => 'available',
            'system_free_bytes' => 'free',
            'process_rss_bytes' => 'process_rss',
        ] as $k => $kind) {
            $val = $mem[$k] ?? null;
            if ($val !== null) {
                $lines[] = $this->promLine('ingot_system_memory_bytes', (int) $val, array_merge($labels, ['kind' => $kind]));
            }
        }

        return $lines;
    }

    /*
     PHP-FPM POOL METRICS
     */
    private function fpmPromLines(array $labels): array
    {
        $json = @file_get_contents('http://localhost:8080/fpm-status?json&full');

        if ($json === false) {
            return [];
        }

        $s = json_decode($json, true);

        if (!is_array($s)) {
            return [];
        }

        $pool = $s['pool'] ?? 'www';
        $pl = array_merge($labels, ['pool' => $pool]);

        $lines = [];

        $lines[] = '# HELP ingot_fpm_active_processes Number of active FPM workers';
        $lines[] = '# TYPE ingot_fpm_active_processes gauge';
        $lines[] = $this->promLine('ingot_fpm_active_processes', (int) ($s['active processes'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_idle_processes Number of idle FPM workers';
        $lines[] = '# TYPE ingot_fpm_idle_processes gauge';
        $lines[] = $this->promLine('ingot_fpm_idle_processes', (int) ($s['idle processes'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_total_processes Total FPM workers';
        $lines[] = '# TYPE ingot_fpm_total_processes gauge';
        $lines[] = $this->promLine('ingot_fpm_total_processes', (int) ($s['total processes'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_max_active_processes Max active workers since start';
        $lines[] = '# TYPE ingot_fpm_max_active_processes gauge';
        $lines[] = $this->promLine('ingot_fpm_max_active_processes', (int) ($s['max active processes'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_listen_queue Requests waiting in listen queue';
        $lines[] = '# TYPE ingot_fpm_listen_queue gauge';
        $lines[] = $this->promLine('ingot_fpm_listen_queue', (int) ($s['listen queue'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_max_listen_queue Max listen queue since start';
        $lines[] = '# TYPE ingot_fpm_max_listen_queue gauge';
        $lines[] = $this->promLine('ingot_fpm_max_listen_queue', (int) ($s['max listen queue'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_max_children_reached Times max_children was hit';
        $lines[] = '# TYPE ingot_fpm_max_children_reached counter';
        $lines[] = $this->promLine('ingot_fpm_max_children_reached', (int) ($s['max children reached'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_accepted_connections_total Total accepted connections';
        $lines[] = '# TYPE ingot_fpm_accepted_connections_total counter';
        $lines[] = $this->promLine('ingot_fpm_accepted_connections_total', (int) ($s['accepted conn'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_slow_requests Total slow requests';
        $lines[] = '# TYPE ingot_fpm_slow_requests counter';
        $lines[] = $this->promLine('ingot_fpm_slow_requests', (int) ($s['slow requests'] ?? 0), $pl);

        $lines[] = '# HELP ingot_fpm_memory_peak_bytes Pool memory peak';
        $lines[] = '# TYPE ingot_fpm_memory_peak_bytes gauge';
        $lines[] = $this->promLine('ingot_fpm_memory_peak_bytes', (int) ($s['memory peak'] ?? 0), $pl);

        $processes = $s['processes'] ?? [];

        if (!empty($processes)) {
            $totalMemory = 0;
            $maxMemory = 0;
            $maxDuration = 0;

            foreach ($processes as $proc) {
                $mem = (int) ($proc['last request memory'] ?? 0);
                $dur = (int) ($proc['request duration'] ?? 0);
                $totalMemory += $mem;

                if ($mem > $maxMemory) {
                    $maxMemory = $mem;
                }

                if ($dur > $maxDuration) {
                    $maxDuration = $dur;
                }
            }

            $avgMemory = count($processes) > 0 ? (int) ($totalMemory / count($processes)) : 0;

            $lines[] = '# HELP ingot_fpm_worker_avg_memory_bytes Average memory per worker';
            $lines[] = '# TYPE ingot_fpm_worker_avg_memory_bytes gauge';
            $lines[] = $this->promLine('ingot_fpm_worker_avg_memory_bytes', $avgMemory, $pl);

            $lines[] = '# HELP ingot_fpm_worker_max_memory_bytes Largest memory by a single worker';
            $lines[] = '# TYPE ingot_fpm_worker_max_memory_bytes gauge';
            $lines[] = $this->promLine('ingot_fpm_worker_max_memory_bytes', $maxMemory, $pl);

            $lines[] = '# HELP ingot_fpm_worker_max_request_duration_microseconds Longest running request';
            $lines[] = '# TYPE ingot_fpm_worker_max_request_duration_microseconds gauge';
            $lines[] = $this->promLine('ingot_fpm_worker_max_request_duration_microseconds', $maxDuration, $pl);

            $lines[] = '# HELP ingot_fpm_estimated_pool_memory_bytes Estimated total pool memory';
            $lines[] = '# TYPE ingot_fpm_estimated_pool_memory_bytes gauge';
            $lines[] = $this->promLine('ingot_fpm_estimated_pool_memory_bytes', $avgMemory * count($processes), $pl);
        }

        return $lines;
    }

    /*
     HELPERS
     */
    private function wantsJson(Request $request): bool
    {
        return strtolower((string) $request->query('format', '')) === 'json';
    }

    private function promResponse(array $lines): Response
    {
        return response(implode("\n", $lines) . "\n", 200)
          ->header('Content-Type', 'text/plain; version=0.0.4; charset=utf-8');
    }

    private function promLine(string $metric, int|float $value, array $labels = []): string
    {
        if (empty($labels)) {
            return $metric . ' ' . $value;
        }

        $pairs = [];
        foreach ($labels as $k => $v) {
            $pairs[] = $k . '="' . $this->promEscape((string) $v) . '"';
        }

        return $metric . '{' . implode(',', $pairs) . '} ' . $value;
    }

    private function promEscape(string $s): string
    {
        $s = str_replace('\\', '\\\\', $s);
        $s = str_replace('"', '\\"', $s);
        $s = str_replace("\n", '\\n', $s);
        $s = str_replace("\r", '\\r', $s);

        return $s;
    }

    private function appLabels(): array
    {
        return [
            'app' => (string) config('app.name'),
            'env' => (string) app()->environment(),
        ];
    }

    private function msSince(float $t0): float
    {
        return round((microtime(true) - $t0) * 1000, 2);
    }

    private function truncate(string $s, int $max): string
    {
        return mb_strlen($s) > $max ? mb_substr($s, 0, $max) . '…' : $s;
    }

    private function reasonCode(Throwable $e): string
    {
        $m = strtolower($e->getMessage());

        if (strpos($m, 'timeout') !== false || strpos($m, 'timed out') !== false) {
            return 'timeout';
        }

        if (strpos($m, 'connect') !== false || strpos($m, 'connection') !== false) {
            return 'connection';
        }

        if (strpos($m, 'permission') !== false || strpos($m, 'access denied') !== false) {
            return 'permission';
        }

        return 'error';
    }
}
