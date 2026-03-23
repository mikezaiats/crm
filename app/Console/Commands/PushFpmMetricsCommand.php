<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;
use PrometheusPushGateway\PushGateway;
use Throwable;

class PushFpmMetricsCommand extends Command
{
    protected $signature = 'metrics:push-fpm';

    protected $description = 'Push PHP-FPM pool metrics to Prometheus Pushgateway';

    public function handle(): int
    {
        $pushgatewayUrl = config('services.prometheus.pushgateway_url');

        if (!$pushgatewayUrl) {
            return self::SUCCESS;
        }

        try {
            $statusJson = @file_get_contents('http://localhost:8080/fpm-status?json&full');

            if ($statusJson === false) {
                $this->error('Could not reach FPM status page');

                return self::FAILURE;
            }

            $status = json_decode($statusJson, true);

            if (!$status) {
                $this->error('Invalid FPM status JSON');

                return self::FAILURE;
            }

            $registry = new CollectorRegistry(new InMemory());
            $pool = $status['pool'] ?? 'www';

            $registry->getOrRegisterGauge('portal_fpm', 'active_processes', 'Active FPM workers', ['pool'])
                ->set($status['active processes'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'idle_processes', 'Idle FPM workers', ['pool'])
                ->set($status['idle processes'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'total_processes', 'Total FPM workers', ['pool'])
                ->set($status['total processes'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'max_active_processes', 'Max active processes since start', ['pool'])
                ->set($status['max active processes'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'listen_queue', 'Requests waiting in queue', ['pool'])
                ->set($status['listen queue'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'max_listen_queue', 'Max listen queue since start', ['pool'])
                ->set($status['max listen queue'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'max_children_reached', 'Times max_children was hit', ['pool'])
                ->set($status['max children reached'] ?? 0, [$pool]);

            $registry->getOrRegisterCounter('portal_fpm', 'accepted_connections_total', 'Total accepted connections', ['pool'])
                ->incBy($status['accepted conn'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'slow_requests', 'Slow requests count', ['pool'])
                ->set($status['slow requests'] ?? 0, [$pool]);

            $registry->getOrRegisterGauge('portal_fpm', 'memory_peak_bytes', 'Pool memory peak', ['pool'])
                ->set($status['memory peak'] ?? 0, [$pool]);

            $processes = $status['processes'] ?? [];

            if (!empty($processes)) {
                $memoryByState = ['Idle' => 0, 'Running' => 0];
                $countByState = ['Idle' => 0, 'Running' => 0];
                $maxRequestDuration = 0;
                $totalRequestMemory = 0;
                $maxRequestMemory = 0;
                $slowProcesses = [];

                foreach ($processes as $proc) {
                    $state = $proc['state'] ?? 'Unknown';
                    $lastMemory = $proc['last request memory'] ?? 0;
                    $duration = $proc['request duration'] ?? 0;

                    $countByState[$state] = ($countByState[$state] ?? 0) + 1;
                    $memoryByState[$state] = ($memoryByState[$state] ?? 0) + $lastMemory;
                    $totalRequestMemory += $lastMemory;

                    if ($lastMemory > $maxRequestMemory) {
                        $maxRequestMemory = $lastMemory;
                    }

                    if ($duration > $maxRequestDuration) {
                        $maxRequestDuration = $duration;
                    }

                    if ($duration > 1000000) {
                        $slowProcesses[] = [
                            'pid' => $proc['pid'] ?? 0,
                            'state' => $state,
                            'duration_s' => round($duration / 1000000, 2),
                            'memory_mb' => round($lastMemory / 1024 / 1024, 2),
                            'uri' => $proc['request URI'] ?? '',
                            'requests' => $proc['requests'] ?? 0,
                        ];
                    }
                }

                $registry->getOrRegisterGauge('portal_fpm', 'worker_max_request_duration_us', 'Longest running request in microseconds', ['pool'])
                    ->set($maxRequestDuration, [$pool]);

                $registry->getOrRegisterGauge('portal_fpm', 'worker_max_request_memory_bytes', 'Largest memory used by a single request', ['pool'])
                    ->set($maxRequestMemory, [$pool]);

                $avgMemory = count($processes) > 0 ? $totalRequestMemory / count($processes) : 0;
                $registry->getOrRegisterGauge('portal_fpm', 'worker_avg_memory_bytes', 'Average memory per worker', ['pool'])
                    ->set(round($avgMemory), [$pool]);

                $estimatedTotal = ($status['total processes'] ?? 0) * $avgMemory;
                $registry->getOrRegisterGauge('portal_fpm', 'estimated_pool_memory_bytes', 'Estimated total pool memory', ['pool'])
                    ->set(round($estimatedTotal), [$pool]);

                $maxChildrenMemory = 16 * $avgMemory;
                $registry->getOrRegisterGauge('portal_fpm', 'estimated_max_children_memory_bytes', 'Estimated memory if all 16 children active', ['pool'])
                    ->set(round($maxChildrenMemory), [$pool]);

                $this->info("FPM: {$status['active processes']} active, {$status['idle processes']} idle, {$status['total processes']} total");
                $this->info("Memory: avg " . round($avgMemory / 1024 / 1024, 1) . "MB/worker, peak " . round(($status['memory peak'] ?? 0) / 1024 / 1024, 1) . "MB pool");
                $this->info("Max active ever: {$status['max active processes']}, max_children reached: {$status['max children reached']}");

                if (!empty($slowProcesses)) {
                    $this->warn('Slow processes (>1s):');
                    foreach ($slowProcesses as $sp) {
                        $this->line("  PID {$sp['pid']} [{$sp['state']}] {$sp['duration_s']}s {$sp['memory_mb']}MB {$sp['uri']}");
                    }
                }
            }

            $pushGateway = new PushGateway($pushgatewayUrl);
            $pushGateway->push($registry, 'portal_fpm_metrics', ['instance' => gethostname()]);
        } catch (Throwable $e) {
            Log::channel('jobs')->warning('Failed to push FPM metrics', [
                'error' => $e->getMessage(),
            ]);
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
