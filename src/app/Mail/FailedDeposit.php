<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FailedDeposit extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $lang = 'en')
    {
        $this->subject = trans('emails.failed_deposit_s', [], $lang);

        $this->lang = $lang;

        $this->user_name = $userObj->getUserHolderName();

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
        return $this->view('emails.members.failed_deposit');
    }
}
