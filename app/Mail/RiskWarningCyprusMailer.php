<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RiskWarningCyprusMailer extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $user_name;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $userLocale = 'en')
    {
        $this->lang = $userLocale;

        $this->subject = trans('emails.risk_warning_cyprus_subject', [], $this->lang);

        $this->user = $user;

        $this->user_name = $user->getUserHolderName();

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
       return $this->view('emails.members.risk_warning_cyprus');
    }
}
