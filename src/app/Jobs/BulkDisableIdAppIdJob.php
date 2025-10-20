<?php

namespace App\Jobs;

use App\Mail\NotifyJobFailed;
use App\Models\Application;
use App\Models\DisabledApplication;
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

        $this->onQueue((string) config('queue.connections.database.queue_long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $comment = $this->comment;

        $disable = Application::query()->whereIn('id', $this->app_ids)->get()->chunk(100);

        foreach ($disable as $apps) {
            foreach ($apps as $app) {
                DisabledApplication::query()->updateOrCreate([
                    'application_id' => $app->id,
                ], [
                    'comment' => $comment,
                ]);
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
                    jobName: 'Bulk Disable Applications',
                )
            )
        );
    }
}
