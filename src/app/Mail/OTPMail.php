<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OTPMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $otp;

    public $lang;

    public $source;

    public function __construct($otp, $user = null)
    {
        $this->otp = $otp;

        $this->lang = $user?->language?->abbreviation ?? locale();

        $this->subject = trans('emails.your_otp', [], $this->lang);

        $this->source = source_host($user?->application?->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.mail_otp');
    }
}
