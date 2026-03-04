<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\AccountFormVersion;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class NewAccountFormVersionReleasedJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        protected AccountFormVersion $accountFormVersion
    ) {
        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $accountFormVersion = $this->accountFormVersion;

        $affectedUsers = $accountFormVersion->affectedUsers()->with([
            'language:id,abbreviation',
            'application.affiliateWebsite'
        ])->where('notified', false)->get();

        // Process in chunks to avoid timeout
        $affectedUsers->chunk(250)->each(function ($chunkedUsers) use ($accountFormVersion) {
            dispatch(new ProcessUserNotificationsJob($accountFormVersion, $chunkedUsers));
        });
    }
}
