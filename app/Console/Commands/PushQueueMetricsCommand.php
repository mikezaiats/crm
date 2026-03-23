<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;
use PrometheusPushGateway\PushGateway;
use Throwable;

class PushQueueMetricsCommand extends Command
{
    protected $signature = 'metrics:push-queue';

    protected $description = 'Push queue depth and failed job metrics to Prometheus Pushgateway';

    public function handle(): int
    {
        $pushgatewayUrl = config('services.prometheus.pushgateway_url');

        if (!$pushgatewayUrl) {
            return self::SUCCESS;
        }

        try {
            $registry = new CollectorRegistry(new InMemory());

            $queueDepths = DB::table('jobs')
                ->selectRaw('queue, count(*) as depth')
                ->groupBy('queue')
                ->pluck('depth', 'queue');

            $allQueues = collect(config('queue.queues_names.web'))
                ->merge(collect(config('queue.queues_names.cron')))
                ->values();

            $depthGauge = $registry->getOrRegisterGauge(
                'portal_queue',
                'depth',
                'Number of jobs waiting in queue',
                ['queue']
            );

            foreach ($allQueues as $queue) {
                $depthGauge->set($queueDepths->get($queue, 0), [$queue]);
            }

            foreach ($queueDepths as $queue => $depth) {
                if (!$allQueues->contains($queue)) {
                    $depthGauge->set($depth, [$queue]);
                }
            }

            $totalDepth = $queueDepths->sum();
            $registry->getOrRegisterGauge(
                'portal_queue',
                'depth_total',
                'Total jobs waiting across all queues',
                []
            )->set($totalDepth, []);

            $failedCount = DB::table('failed_jobs')->count();
            $registry->getOrRegisterGauge(
                'portal_queue',
                'failed_total',
                'Total failed jobs',
                []
            )->set($failedCount, []);

            $recentFailed = DB::table('failed_jobs')
                ->selectRaw('queue, count(*) as cnt')
                ->where('failed_at', '>=', now()->subHour())
                ->groupBy('queue')
                ->pluck('cnt', 'queue');

            $failedGauge = $registry->getOrRegisterGauge(
                'portal_queue',
                'failed_last_hour',
                'Failed jobs in the last hour by queue',
                ['queue']
            );

            foreach ($recentFailed as $queue => $cnt) {
                $failedGauge->set($cnt, [$queue]);
            }

            $oldestJob = DB::table('jobs')->min('created_at');
            if ($oldestJob) {
                $waitSeconds = time() - (int) $oldestJob;
                $registry->getOrRegisterGauge(
                    'portal_queue',
                    'oldest_job_wait_seconds',
                    'How long the oldest job has been waiting',
                    []
                )->set(max(0, $waitSeconds), []);
            }

            $pendingByJob = DB::table('jobs')
                ->selectRaw("queue, JSON_UNQUOTE(JSON_EXTRACT(payload, '$.displayName')) as job_class, count(*) as cnt")
                ->groupBy('queue', 'job_class')
                ->orderByDesc('cnt')
                ->get();

            $pendingJobGauge = $registry->getOrRegisterGauge(
                'portal_queue',
                'pending_by_job',
                'Pending jobs by queue and job class',
                ['queue', 'job_name']
            );

            foreach ($pendingByJob as $row) {
                $jobName = class_basename($row->job_class ?? 'Unknown');
                $pendingJobGauge->set($row->cnt, [$row->queue, $jobName]);
            }

            $failedByJob = DB::table('failed_jobs')
                ->selectRaw("queue, JSON_UNQUOTE(JSON_EXTRACT(payload, '$.displayName')) as job_class, count(*) as cnt")
                ->groupBy('queue', 'job_class')
                ->orderByDesc('cnt')
                ->get();

            $failedJobGauge = $registry->getOrRegisterGauge(
                'portal_queue',
                'failed_by_job',
                'Failed jobs by queue and job class',
                ['queue', 'job_name']
            );

            foreach ($failedByJob as $row) {
                $jobName = class_basename($row->job_class ?? 'Unknown');
                $failedJobGauge->set($row->cnt, [$row->queue, $jobName]);
            }

            $pushGateway = new PushGateway($pushgatewayUrl);
            $pushGateway->push($registry, 'portal_queue_metrics', ['instance' => gethostname()]);

            $this->info("Pushed queue metrics: {$totalDepth} pending, {$failedCount} failed");

            if ($pendingByJob->isNotEmpty()) {
                $this->info('Pending:');
                foreach ($pendingByJob as $row) {
                    $this->line("  {$row->queue} / " . class_basename($row->job_class ?? 'Unknown') . ": {$row->cnt}");
                }
            }

            if ($failedByJob->isNotEmpty()) {
                $this->info('Failed:');
                foreach ($failedByJob as $row) {
                    $this->line("  {$row->queue} / " . class_basename($row->job_class ?? 'Unknown') . ": {$row->cnt}");
                }
            }
        } catch (Throwable $e) {
            Log::channel('jobs')->warning('Failed to push queue metrics', [
                'error' => $e->getMessage(),
            ]);
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
