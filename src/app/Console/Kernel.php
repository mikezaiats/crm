<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $transactionQueue = (string) config('queue.connections.database.queue_transaction');
        $notifyQueue = (string) config('queue.connections.database.queue_notify');
        $defaultQueue = (string) config('queue.connections.database.queue');
        $thirdPartyQueue = (string) config('queue.connections.database.queue_third_party');
        $longRunQueue = (string) config('queue.connections.database.queue_long_run');

        // Keep this if your cache store supports atomic locks (Redis/Memcached)
        $schedule->command('queue:restart')->hourly()->onOneServer();

        /* Fast / transaction */
        $schedule->command('queue:work', [
            '--queue' => implode(',', [$transactionQueue]),
            '--stop-when-empty',
            '--no-interaction',
            '--sleep' => 1,
            '--backoff' => 60,
            '--timeout' => 300,
            '--memory' => 512,
            '--max-jobs' => 100,
        ])->withoutOverlapping()->runInBackground();

        /* Notify */
        $schedule->command('queue:work', [
            '--queue' => implode(',', [$notifyQueue, $defaultQueue, $thirdPartyQueue]),
            '--stop-when-empty',
            '--no-interaction',
            '--sleep' => 2,
            '--backoff' => 120,
            '--timeout' => 600,
            '--memory' => 512,
            '--max-jobs' => 120,
        ])->withoutOverlapping()->runInBackground();

        /* Default */
        $schedule->command('queue:work', [
            '--queue' => implode(',', [$defaultQueue, $notifyQueue, $thirdPartyQueue]),
            '--stop-when-empty',
            '--no-interaction',
            '--sleep' => 3,
            '--backoff' => 180,
            '--timeout' => 1200,
            '--memory' => 1024,
            '--max-jobs' => 120,
        ])->withoutOverlapping()->runInBackground();

        /* Third party */
        $schedule->command('queue:work', [
            '--queue' => implode(',', [$thirdPartyQueue, $defaultQueue, $notifyQueue]),
            '--stop-when-empty',
            '--no-interaction',
            '--sleep' => 5,
            '--backoff' => 300,
            '--timeout' => 1800,
            '--memory' => 1024,
            '--max-jobs' => 120,
        ])->withoutOverlapping()->runInBackground();

        /* Long-run */
        $schedule->command('queue:work', [
            '--queue' => $longRunQueue,
            '--stop-when-empty',
            '--no-interaction',
            '--sleep' => 5,
            '--backoff' => 300,
            '--timeout' => 3600,
            '--memory' => 2048,
            '--max-jobs' => 60,
        ])->withoutOverlapping()->runInBackground();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
