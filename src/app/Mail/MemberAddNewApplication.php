<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberAddNewApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $email;

    public $password;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $password, $lang = 'en')
    {
        $this->subject = trans('emails.welcome_s', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $userObj->getUserHolderName();
        $this->email = $userObj->email;
        $this->password = $password;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.member_add_new_application');
    }
}
