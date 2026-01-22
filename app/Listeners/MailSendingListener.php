<?php

namespace App\Listeners;

use Illuminate\Mail\Events\MessageSending;

class MailSendingListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
    }

    public function handle(MessageSending $swiftMessage)
    {
        if (in_array(config('app.env'), ['local', 'staging']) && site_config('mail_to_address')) {
            $address = $swiftMessage->message->getHeaders()->get('to')->toString() ?? null;
            $swiftMessage->message->to(site_config('mail_to_address'));
            $swiftMessage->message->subject($swiftMessage->message->getSubject()." -- LOCAL ($address)");
        }
    }
}
