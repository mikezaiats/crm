<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyUserJoinPartner extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    public $client_name;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $lang = 'en')
    {
        $this->client_name = $user->getUserHolderName();
        $this->subject = trans('emails.user_new_partnership_lead_subject', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.notifiy_user_become_partner');
    }
}
