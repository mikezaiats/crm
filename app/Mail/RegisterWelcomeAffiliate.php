<?php

namespace App\Mail;

use App\Libraries\CellxpertApi\Cellxpert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterWelcomeAffiliate extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $password;

    public $user_name;

    public $source;

    public $lang;

    public $cellxpert_link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $userName, $userPassword)
    {
        $this->user = $user;

        $lang = $user->language?->abbreviation;

        $this->user_name = $userName;

        $this->password = $userPassword;

        $this->subject = trans('emails.welcome_s', [], $lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->cellxpert_link = Cellxpert::$login_link;
        $this->lang = $lang;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.register.welcome_affiliate');
    }
}
