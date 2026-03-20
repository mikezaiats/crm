<?php

namespace App\Jobs;

use App\Mail\NewAccountFormVersionReleased;
use App\Models\AccountFormVersion;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;
use App\Traits\TracksJobMemory;

class ProcessUserNotificationsJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected AccountFormVersion $accountFormVersion;

    protected $users;

    /**
     * Create a new job instance.
     */
    public function __construct(AccountFormVersion $accountFormVersion, $users)
    {
        $this->onQueue(config('queue.queues_names.web.notify'));

        $this->accountFormVersion = $accountFormVersion;
        $this->users = $users;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();

        $userIds = [];

        foreach ($this->users as $user) {
            try {
                // Send email asynchronously
                Mail::to($user->email)
                    ->locale($user->language->abbreviation ?? 'en')
                    ->send(new NewAccountFormVersionReleased($this->accountFormVersion, $user));

                $userIds[] = $user->id;
            } catch (Throwable $e) {
            }
        }

        // Batch update the notified status
        if (!empty($userIds)) {
            $this->accountFormVersion->affectedUsers()
                ->whereIn('id', $userIds)
                ->update(['notified' => true]);
        }

        $this->stopMemoryTracking();
    }
}
