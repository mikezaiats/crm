<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JoComplianceRejectApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $lang;

    public $source;

    public $comment;

    public function __construct($user, $comment = null, $lang = 'en')
    {
        $this->subject = trans('emails.reject_account_application_s', [], $lang);

        $this->lang = $lang;

        $this->comment = $comment;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user = $user->getUserHolderName();
    }

    public function build()
    {
        return $this->view('emails.members.jo_compliance_application_rejection');
    }
}
