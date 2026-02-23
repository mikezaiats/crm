<?php

namespace App\Listeners;

use App\Events\User\UserApplicationApproved;
use Illuminate\Support\Facades\Http;
use Throwable;

class SendMobileWebhookEventListener
{
    /**
     * Handle the event.
     */
    public function handle(UserApplicationApproved $event): void
    {
        $config = config('services.mobile_webhook');
        $application = $event->application;
        $user = $application->mainUser;

        if (!$config['enabled']) {
            return;
        }

        if (!$config['base_url'] || !$config['api_key']) {
            return;
        }

        if ($application->completed == '0' || $application->approved == '0') {
            return;
        }

        $data = [
            'clientId' => $user->id,
            'eventName' => 'user_application_approved',
        ];

        try {
            Http::baseUrl($config['base_url'])
                ->throw()
                ->timeout($config['timeout'])
                ->withHeader('X-Api-Key', $config['api_key'])
                ->post('/webhooks/crm/push-event', $data);
        } catch (Throwable $e) {
            report_error(
                ['table_name' => 'mobile_webhook', 'request' => json_encode($data)],
                $e
            );
        }
    }
}
