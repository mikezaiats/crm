<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewCompleteApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $email;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user_name = $user->getUserHolderName();
        $this->email = $user->email;
        $this->lang = $user->language->abbreviation ?? 'en';
        $this->subject = trans('emails.verification_request', [], $this->lang);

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
        return $this->view('emails.notifications.new_complete_application');
    }
}
