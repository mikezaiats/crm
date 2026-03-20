<?php

namespace App\Jobs;

use App\Mail\NotifyJobFailed;
use App\Models\Application;
use App\Models\DisabledApplication;
use App\Traits\TracksJobMemory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class BulkDisableIdAppIdJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    /**
     * Create a new job instance.
     */
    private $app_ids;

    private $comment;

    private $user;

    public function __construct($app_ids, $comment, $user)
    {
        $this->app_ids = $app_ids;

        $this->comment = $comment;

        $this->user = $user;

        $this->onQueue((string) config('queue.queues_names.web.long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();
        $comment = $this->comment;

        $disable = Application::query()->whereIn('id', $this->app_ids)->get()->chunk(100);
        $this->logMemoryCheckpoint('after loading applications', $disable->flatten()->count());

        foreach ($disable as $apps) {
            foreach ($apps as $app) {
                DisabledApplication::query()->updateOrCreate([
                    'application_id' => $app->id,
                ], [
                    'comment' => $comment,
                ]);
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
                    jobName: 'Bulk Disable Applications',
                )
            )
        );
    }
}
