<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewJoinPartner extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order_type;

    public $client_name;

    public $statuses;

    public $order_status;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $lang = 'en')
    {
        $order_type = 'Become a Partner';
        $this->subject = trans('emails.mt_order_s', ['order_type' => $order_type], $lang);
        $this->lang = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->client_name = $user->getUserHolderName();
        $this->order_type = $order_type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.notifiy_new_become_partner');
    }
}
