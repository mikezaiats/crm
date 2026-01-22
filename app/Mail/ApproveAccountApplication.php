<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveAccountApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $lang = 'en', $comment = '')
    {
        $this->user_name = $userObj->getUserHolderName();

        $this->subject = trans('emails.approve_account_application_s', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->comment = $comment;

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
        return $this->view('emails.members.approve_account_application');
    }
}
