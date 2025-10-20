<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectRequestMamAccount extends Mailable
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
        $this->subject = trans('emails.reject_request_open_mam_account', [], $lang);
        $this->comment = $comment;
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.reject_request_open_mam_account');
    }
}
