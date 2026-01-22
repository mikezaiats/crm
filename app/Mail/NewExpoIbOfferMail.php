<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewExpoIbOfferMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $userObj;

    /**
     * Create a new message instance.
     */
    public function __construct($userObj, $source)
    {
        $this->lang = $userObj?->language->abbreviation ?? 'en';
        $this->subject = trans('emails.welcome_message_expo_dubai', [], $this->lang);

        $this->userObj = $userObj;
        $this->user_name = $userObj->getUserHolderName();

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.expo_ib_offer');
    }
}
