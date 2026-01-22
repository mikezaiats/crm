<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterWelcome extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $password;

    public $user_name;

    public $lang;

    public $source;

    public $expo_dubai_referral = false;

    public $legal_notice_acknowledged_at = null;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $userPassword = null, $attachPassword = null, $userLocale = 'en')
    {
        $this->lang = $userLocale;

        $this->expo_dubai_referral = $user->application->isEligibleForDubaiExpo();

        if ($this->expo_dubai_referral) {
            $this->subject = trans('emails.welcome_message_expo_dubai', [], $this->lang);
        } else {
            $this->subject = trans('emails.welcome_s', [], $this->lang);
        }

        $this->user = $user;
        $this->user_name = $user->getUserHolderName();

        if ($this->user->can('access-jsc-regulation') && locale() == 'en') {
            $this->legal_notice_acknowledged_at = true;
        }

        if ($attachPassword && $userPassword) {
            $this->password = $userPassword;
        }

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
        if ($this->expo_dubai_referral) {
            return $this->view('emails.register.welcome_expo_dubai');
        }

        return $this->view('emails.register.welcome');
    }
}
