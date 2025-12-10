<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RiskWarningDisclosureNotify extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $userLocale = 'en')
    {
        $this->lang = $userLocale ?? 'en';

        $this->subject = trans('emails.risk_warning_disclosure_subject', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.risk_warning_disclosure_notify');
    }
}
