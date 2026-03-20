<?php

namespace App\Jobs;

use App\Mail\NotifyJobFailed;
use App\Models\AppRelation;
use App\Traits\TracksJobMemory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class BulkRemoveReferralJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    /**
     * Create a new job instance.
     */
    public function __construct(public $app_ids, public $comment, public $user)
    {
        $this->onQueue((string) config('queue.queues_names.web.long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();
        $applications = AppRelation::query()
            ->whereIn('parent_app_id', $this->app_ids)
            ->get()
            ->chunk(100);
        $this->logMemoryCheckpoint('after loading relations', $applications->flatten()->count());

        foreach ($applications as $apps) {
            foreach ($apps as $app) {
                $app->comment = $this->comment;
                $app->parent_app_id = null;
                $app->save();
            }
        }
        $this->stopMemoryTracking();
    }

    public function failed(Throwable $exception): void
    {
        dispatch(
            new MailingJob(
                $this->user->email,
                new NotifyJobFailed(
                    exception: $exception,
                    jobName: 'Bulk Remove Referrals',
                )
            )
        );
    }
}
