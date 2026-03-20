<?php

namespace App\Jobs;

use App\Mail\NewAssignedUser;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Traits\TracksJobMemory;

class NewAssignedUserJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public $appRelation, public array $receivers)
    {
        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();
        try {
            if (!$this->appRelation) {
                return;
            }

            $this->appRelation->loadMissing('childApplication.user');
            $assignedUsers = $this->appRelation->childApplication?->user;

            // notify sales
            $receivers = array_filter($this->receivers);
            if ($receivers) {
                $relatedUserEmails = User::query()->whereIntegerInRaw('application_id', array_unique($receivers))->pluck('email')->toArray();
                $userLocale = 'en';
                Mail::to($relatedUserEmails)->locale($userLocale)->send(new NewAssignedUser($assignedUsers, $userLocale));
            }
        } finally {
            $this->stopMemoryTracking();
        }
    }
}
