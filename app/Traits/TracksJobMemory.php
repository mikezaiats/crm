<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

trait TracksJobMemory
{
    private float $jobStartTime;

    private int $jobStartMemory;

    /**
     * Boot memory tracking — call at the beginning of handle().
     */
    protected function startMemoryTracking(): void
    {
        $this->jobStartTime = microtime(true);
        $this->jobStartMemory = memory_get_usage(true);

        Log::channel('jobs')->info(static::class . ' started', [
            'job' => class_basename(static::class),
            'memory_start_mb' => round($this->jobStartMemory / 1024 / 1024, 2),
            'php_memory_limit' => ini_get('memory_limit'),
            'queue' => $this->queue ?? 'default',
            'attempt' => method_exists($this, 'attempts') ? $this->attempts() : 1,
        ]);
    }

    /**
     * Finish memory tracking — call at the end of handle().
     */
    protected function stopMemoryTracking(): void
    {
        $duration = round(microtime(true) - $this->jobStartTime, 2);
        $endMemory = memory_get_usage(true);
        $peakMemory = memory_get_peak_usage(true);
        $memoryDelta = $endMemory - $this->jobStartMemory;

        Log::channel('jobs')->info(static::class . ' finished', [
            'job' => class_basename(static::class),
            'duration_s' => $duration,
            'memory_end_mb' => round($endMemory / 1024 / 1024, 2),
            'memory_peak_mb' => round($peakMemory / 1024 / 1024, 2),
            'memory_delta_mb' => round($memoryDelta / 1024 / 1024, 2),
        ]);

        $this->warnIfHighMemory($peakMemory);
    }

    /**
     * Log memory at a specific checkpoint inside the job.
     *
     * @param  string  $label  A short label describing the checkpoint (e.g., "after query", "before loop").
     * @param  int|null  $recordCount  Optional count of records being processed.
     */
    protected function logMemoryCheckpoint(string $label, ?int $recordCount = null): void
    {
        $elapsed = round(microtime(true) - $this->jobStartTime, 2);
        $current = memory_get_usage(true);
        $peak = memory_get_peak_usage(true);

        $context = [
            'job' => class_basename(static::class),
            'checkpoint' => $label,
            'elapsed_s' => $elapsed,
            'memory_current_mb' => round($current / 1024 / 1024, 2),
            'memory_peak_mb' => round($peak / 1024 / 1024, 2),
            'memory_delta_mb' => round(($current - $this->jobStartMemory) / 1024 / 1024, 2),
        ];

        if ($recordCount !== null) {
            $context['record_count'] = $recordCount;
        }

        Log::channel('jobs')->info(static::class . ' checkpoint', $context);

        $this->warnIfHighMemory($peak);
    }

    /**
     * Emit a warning log when peak memory exceeds 80% of the PHP memory limit.
     */
    private function warnIfHighMemory(int $peakBytes): void
    {
        $limit = $this->parseMemoryLimit();

        if ($limit > 0 && $peakBytes > $limit * 0.8) {
            $pct = round($peakBytes / $limit * 100, 1);

            Log::channel('jobs')->warning(static::class . ' HIGH MEMORY', [
                'job' => class_basename(static::class),
                'peak_mb' => round($peakBytes / 1024 / 1024, 2),
                'limit_mb' => round($limit / 1024 / 1024, 2),
                'usage_pct' => $pct,
            ]);
        }
    }

    /**
     * Convert PHP memory_limit ini value to bytes.
     */
    private function parseMemoryLimit(): int
    {
        $limit = ini_get('memory_limit');

        if ($limit === '-1') {
            return 0;
        }

        $value = (int) $limit;
        $unit = strtolower(substr(trim($limit), -1));

        return match ($unit) {
            'g' => $value * 1024 * 1024 * 1024,
            'm' => $value * 1024 * 1024,
            'k' => $value * 1024,
            default => $value,
        };
    }
}
