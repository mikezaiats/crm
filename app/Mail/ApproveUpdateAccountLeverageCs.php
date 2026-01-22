<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveUpdateAccountLeverageCs extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $login;

    public $leverage;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $user_name, $login, $leverage, $lang = 'en')
    {
        $this->subject = trans('emails.approve_update_levarage_s', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $user_name;

        $this->login = $login;

        $this->leverage = $leverage;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.approve_update_account_levarage_cs');
    }
}
