<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MembersStoreDemoAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $login;

    public $password;

    public $inv_password;

    public $server_name;

    public $mt_group_name;

    public $platform_name;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email_data)
    {
        $user = $email_data['user'];

        $this->login = $email_data['login'];
        $this->password = $email_data['password'];
        $this->inv_password = $email_data['inv_password'];
        $this->server_name = $email_data['server_name'];
        $this->mt_group_name = $email_data['mt_group_name'];
        $this->platform_name = $email_data['platform_name'];

        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.reg_demo_s', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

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
        return $this->view('emails.members.demo');
    }
}
