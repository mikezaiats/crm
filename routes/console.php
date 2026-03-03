<?php

use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| Queue Scheduling
|--------------------------------------------------------------------------
|
| Workers use --stop-when-empty: they drain the queue then exit naturally.
| everyMinute() re-spawns them as soon as new jobs arrive.
|   - The crontab runs `php artisan schedule:run` every minute (the trigger).
|   - everyMinute() tells the framework this command is due on every trigger.
|   They always work as a pair; removing either breaks the cycle.
|
| withoutOverlapping(TTL): prevents a duplicate worker on the same pod.
|   TTL (minutes) must be just slightly above (--timeout / 60) so that if
|   the process is hard-killed (SIGKILL / pod OOM) and schedule:finish never
|   fires, the orphaned lock expires quickly and a fresh worker can start.
|   If TTL is too large, a crash leaves the queue dead for that many minutes.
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
$metatraderQueue = (string) config('queue.queues_names.web.metatrader');
$legalQueue = (string) config('queue.queues_names.web.legal');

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
->createMutexNameUsing('transaction-worker-1')
->everyMinute()->withoutOverlapping(7)->onOneServer()->runInBackground();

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
->createMutexNameUsing('transaction-worker-2')
->everyMinute()->withoutOverlapping(7)->onOneServer()->runInBackground();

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
->createMutexNameUsing('auditing-worker-1')
->everyMinute()->withoutOverlapping(12)->onOneServer()->runInBackground();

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
->createMutexNameUsing('auditing-worker-2')
->everyMinute()->withoutOverlapping(12)->onOneServer()->runInBackground();

Schedule::command('queue:work', [
    '--queue' => $metatraderQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 4,
    '--backoff' => 180,
    '--timeout' => 300,
    '--memory' => 512,
    '--max-jobs' => 120,
])
->createMutexNameUsing('metatrader-worker-1')
->everyMinute()->withoutOverlapping(62)->onOneServer()->runInBackground();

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
->createMutexNameUsing('default-worker-1')
->everyMinute()->withoutOverlapping(22)->onOneServer()->runInBackground();

Schedule::command('queue:work', [
    '--queue' => $legalQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 3,
    '--backoff' => 180,
    '--timeout' => 1200,
    '--memory' => 1024,
    '--max-jobs' => 120,
])
->createMutexNameUsing('legal-worker-1')
->everyMinute()->withoutOverlapping(22)->onOneServer()->runInBackground();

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
->createMutexNameUsing('notify-worker-1')
->everyMinute()->withoutOverlapping(12)->onOneServer()->runInBackground();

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
->createMutexNameUsing('notify-worker-2')
->everyMinute()->withoutOverlapping(12)->onOneServer()->runInBackground();

Schedule::command('queue:work', [
    '--queue' => $thirdPartyQueue,
    '--stop-when-empty',
    '--no-interaction',
    '--sleep' => 4,
    '--backoff' => 180,
    '--timeout' => 300,
    '--memory' => 512,
    '--max-jobs' => 120,
])
->createMutexNameUsing('third-party-worker-1')
->everyMinute()->withoutOverlapping(7)->onOneServer()->runInBackground();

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
->createMutexNameUsing('long-run-worker-1')
->everyMinute()->withoutOverlapping(62)->onOneServer()->runInBackground();
