<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveRequestMamAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $login_number;

    public $password;

    public $lang;

    public $source;

    public $comment;

    public function __construct($userObj, $new_mam_login, $account_password, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.approve_request_open_mam_account', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $comment;

        $this->user_name = $userObj->getUserHolderName();

        $this->login_number = $new_mam_login;

        $this->password = $account_password;
    }

    public function build()
    {
        return $this->view('emails.admin.approve_request_open_mam_account');
    }
}
