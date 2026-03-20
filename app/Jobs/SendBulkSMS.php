<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Twilio\Exceptions\ConfigurationException;
use Twilio\Exceptions\TwilioException;
use Twilio\Rest\Client;
use App\Traits\TracksJobMemory;

class SendBulkSMS implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public function __construct(public array $payload)
    {
        $this->onQueue((string) config('queue.queues_names.web.notify'));
    }

    /**
     * @throws ConfigurationException|TwilioException
     */
    public function handle(): void
    {
        $this->startMemoryTracking();

        # send SMS Notifier using twilio
        $s_id = config('twilio.account_sid');
        $auth_token = config('twilio.auth_token');
        $sender_name = config('twilio.sender_name');
        $sender_number = config('twilio.sender_number');

        $twilio_obj = new Client($s_id, $auth_token);

        $message = $this->payload['message'];
        $clients_number = explode(',', $this->payload['clients']);

        foreach ($clients_number as $client_number) {
            $client_number = trim($client_number);

            // Check if this phone number is on the DNC list
            if ($this->isPhoneBlocked($client_number)) {
                continue;
            }

            try {
                $twilio_obj->messages->create($client_number, [
                    'from' => $sender_name,
                    'body' => $message
                ]);
            } catch (ConfigurationException|TwilioException $e) {
                try {
                    $twilio_obj->messages->create($client_number, [
                        'from' => $sender_number,
                        'body' => $message
                    ]);
                } catch (ConfigurationException|TwilioException $e) {
                    Log::error($e->getMessage());
                }
            }
        }

        $this->stopMemoryTracking();
    }

    protected function isPhoneBlocked(string $phoneNumber): bool
    {
        $user = User::query()
            ->withWhereHas('application')
            ->where('phone', 'like', "%{$phoneNumber}%")
            ->first();

        return $user && $user?->application?->isDoNotContact();
    }
}
