<?php

namespace App\Listeners;

use App\Jobs\SyncContactToGetResponseJob;
use Illuminate\Support\Facades\Log;

class SyncUserToGetResponseListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {

    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $user = null;

        if (property_exists($event, 'user')) {
            $user = $event->user;
        } elseif (property_exists($event, 'application')) {
            $user = $event->application?->mainUser;
        }

        if (!$user) {
            return;
        }

        SyncContactToGetResponseJob::dispatch($user);
    }
}