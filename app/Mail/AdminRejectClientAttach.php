<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminRejectClientAttach extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $comment;

    public $lang;

    public $source;

    public function __construct($userObj, $comment, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();
        $this->comment = $comment;

        $this->subject = trans('emails.account_management_notification', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.admin_reject_client_attach');
    }
}
