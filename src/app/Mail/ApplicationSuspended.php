<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationSuspended extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $lang;

    public $source;

    public $comment;

    public function __construct($user, $comment = null, $lang = 'en')
    {
        $this->user = $user->getUserHolderName();

        $this->subject = trans('emails.application_suspended', [], $lang);

        $this->lang = $lang;
        $this->comment = $comment;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.application_suspended');
    }
}
