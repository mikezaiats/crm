<?php

namespace App\Listeners;

use App\Models\UserLoginLog;

class SuccessfulLoginLog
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
        if (!session()->has('original_user_id')) {
            UserLoginLog::addLog($event);
        }
    }
}
