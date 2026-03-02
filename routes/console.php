<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Queue Scheduling
|--------------------------------------------------------------------------
|
| Workers use --stop-when-empty: they drain the queue then exit naturally.
| everyMinute() re-spawns them as soon as new jobs arrive.
|
| withoutOverlapping(N): prevents a duplicate worker on the same pod.
|   The TTL (minutes) is a safety net ONLY for OOM kills and process crashes
|   (SIGKILL), where schedule:finish never fires and the lock is orphaned.
|   Normal Kubernetes restarts send SIGTERM → queue:work finishes the current
|   job, exits cleanly, and releases the lock properly — TTL is not needed
|   for that case, but protects against crashes.
|
| onOneServer(): prevents duplicate workers across pods during rolling deploys.
|
*/

$defaultQueue = (string) config('queue.queues_names.web.default');
$transactionQueue = (string) config('queue.queues_names.web.transaction');
$notifyQueue = (string) config('queue.queues_names.web.notify');
$thirdPartyQueue = (string) config('queue.queues_names.web.third_party');
$longRunQueue = (string) config('queue.queues_names.web.long_run');
$auditingQueue = (string) config('queue.queues_names.web.auditing');

/* Default */
Schedule::command('queue:work', [
    '--queue' => $defaultQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 3,
    '--backoff' => 180,
    '--timeout' => 1200,
    '--memory' => 1024,
    '--max-jobs' => 120,
])
->createMutexNameUsing('queue-worker-default')
->everyMinute()->withoutOverlapping(60)->onOneServer()->runInBackground();

/* Fast / transaction */
Schedule::command('queue:work', [
    '--queue' => $transactionQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 1,
    '--backoff' => 60,
    '--timeout' => 300,
    '--memory' => 512,
    '--max-jobs' => 100,
])
->createMutexNameUsing('queue-worker-transaction')
->everyMinute()->withoutOverlapping(30)->onOneServer()->runInBackground();

Schedule::command('queue:work', [
    '--queue' => $transactionQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 1,
    '--backoff' => 60,
    '--timeout' => 300,
    '--memory' => 512,
    '--max-jobs' => 100,
])
->createMutexNameUsing('queue-worker-transaction-2')
->everyMinute()->withoutOverlapping(30)->onOneServer()->runInBackground();

/* Notify */
Schedule::command('queue:work', [
    '--queue' => $notifyQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 2,
    '--backoff' => 120,
    '--timeout' => 600,
    '--memory' => 512,
    '--max-jobs' => 120,
])
->createMutexNameUsing('queue-worker-notify')
->everyMinute()->withoutOverlapping(45)->onOneServer()->runInBackground();

/* Third party */
Schedule::command('queue:work', [
    '--queue' => $thirdPartyQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 4,
    '--backoff' => 300,
    '--timeout' => 1800,
    '--memory' => 1024,
    '--max-jobs' => 120,
])
->createMutexNameUsing('queue-worker-third-party')
->everyMinute()->withoutOverlapping(90)->onOneServer()->runInBackground();

/* Auditing */
Schedule::command('queue:work', [
    '--queue' => $auditingQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 2,
    '--backoff' => 120,
    '--timeout' => 600,
    '--memory' => 512,
    '--max-jobs' => 120,
])
->createMutexNameUsing('queue-worker-auditing')
->everyMinute()->withoutOverlapping(45)->onOneServer()->runInBackground();

Schedule::command('queue:work', [
    '--queue' => $auditingQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 2,
    '--backoff' => 120,
    '--timeout' => 600,
    '--memory' => 512,
    '--max-jobs' => 120,
])
->createMutexNameUsing('queue-worker-auditing-2')
->everyMinute()->withoutOverlapping(45)->onOneServer()->runInBackground();

/* Long-run */
Schedule::command('queue:work', [
    '--queue' => $longRunQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 5,
    '--backoff' => 300,
    '--timeout' => 3600,
    '--memory' => 2048,
    '--max-jobs' => 60,
])
->createMutexNameUsing('queue-worker-long-run')
->everyMinute()->withoutOverlapping(240)->onOneServer()->runInBackground();
