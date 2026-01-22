<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectAccountApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $comment;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $comment, $lang = 'en')
    {
        $this->subject = trans('emails.reject_account_application_s', [], $lang);

        $this->lang = $lang;

        $this->user_name = $userObj->getUserHolderName();

        $this->comment = $comment;

        $this->source = source_host($userObj->application->getLeadSource());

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
        return $this->view('emails.members.reject_account_application');
    }
}
