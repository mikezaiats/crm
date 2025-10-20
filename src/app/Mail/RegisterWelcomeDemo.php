<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterWelcomeDemo extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $login;

    public $password;

    public $inv_password;

    public $tradingPlatformId;

    public $mt_group_name;

    public $platform_name;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $login, $password, $inv_password, $platform_name, $mt_group_name, $userLocale = 'en')
    {
        $this->subject = trans('emails.reg_demo_s');

        $this->lang = $userLocale;

        $this->user_name = $userObj->full_name;

        $this->login = $login;

        $this->password = $password;

        $this->inv_password = $inv_password;

        $this->platform_name = $platform_name;

        $this->mt_group_name = $mt_group_name;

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
        $email = $this->view('emails.register.demo');

        return $email;
    }
}
