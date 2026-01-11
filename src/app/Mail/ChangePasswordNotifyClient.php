<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ChangePasswordNotifyClient extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $user_name;

    public $source;

    public function __construct($user)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.password_reset_subject', [], $this->lang);

        $source = $user->application->getLeadSource();

        $this->source = source_host($source);

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $user->full_name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.change_password_client');
    }
}
