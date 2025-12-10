<?php

namespace App\Jobs;

use App\Mail\NotifyJobFailed;
use App\Models\MtAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class BulkHideMtAccountIdJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    private $mt_ids;

    private $user;

    public function __construct($mt_ids, $user)
    {
        $this->mt_ids = $mt_ids;

        $this->user = $user;

        $this->onQueue((string) config('queue.connections.database.queue_long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $disable = MtAccount::query()
            ->activeAccount()
            ->whereIn('id', $this->mt_ids)
            ->get()
            ->chunk(100);

        foreach ($disable as $apps) {
            foreach ($apps as $app) {
                $app->hidden = 1;
                $app->disabled_at = now();
                $app->save();
            }
        }
    }

    public function failed(Throwable $exception): void
    {
        dispatch(
            new MailingJob(
                $this->user->email,
                new NotifyJobFailed(
                    exception: $exception,
                    jobName: 'Bulk Hide Metatrader Accounts',
                )
            )
        );
    }
}
