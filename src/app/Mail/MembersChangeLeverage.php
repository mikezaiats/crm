<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MembersChangeLeverage extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->subject = trans('emails.change_leverage_request');

        $this->lang = 'en';

        $this->source = source_host();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.change_leverage_request');
    }
}
