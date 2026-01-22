<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class NotifyMismatchInfo extends Mailable
{
    use Queueable;
    use SerializesModels;

    public string $client_name;

    public string $application_id;

    public array $mismatches;

    public string $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, array $mismatches, string $lang = 'en')
    {
        $this->subject = trans('emails.mismatch_info_notification', [], $lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->client_name = $user->getUserHolderName();
        $this->application_id = $user->application_id;
        $this->mismatches = $mismatches;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.notify_mismatch_info');
    }
}
