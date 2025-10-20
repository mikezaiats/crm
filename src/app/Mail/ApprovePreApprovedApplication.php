<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApprovePreApprovedApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $support_email;

    public $lang;

    public $source;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $support_email, $lang = 'en', $comment = null)
    {
        $this->user_name = $userObj->getUserHolderName();

        $this->support_email = $support_email;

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
        return $this->view('emails.members.approve_pre_approved_application');
    }
}
