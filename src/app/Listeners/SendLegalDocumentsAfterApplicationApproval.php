<?php

namespace App\Listeners;

use App\Events\User\UserApplicationApproved;
use App\Jobs\RegisterWithLegalDocumentsJob;
use App\Mail\RegisterWelcome;
use Illuminate\Contracts\Queue\ShouldQueueAfterCommit;
use Illuminate\Queue\InteractsWithQueue;

class SendLegalDocumentsAfterApplicationApproval implements ShouldQueueAfterCommit
{
    use InteractsWithQueue;

    public function viaQueue(): string
    {
        return config('queue.connections.database.queue_notify');
    }

    /**
     * Handle the event.
     */
    public function handle(UserApplicationApproved $event): void
    {
        $application = $event->application;
        $user = $application->mainUser;

        if (!blank($user->first_name) && !blank($user->last_name)) {
            dispatch_sync(new RegisterWithLegalDocumentsJob(
                userObj: $user,
                mailer: new RegisterWelcome(user: $user, userLocale: $user->language->abbreviation ?? 'en'),
                appType: $user->application->appType->name
            ));
        }
    }
}
