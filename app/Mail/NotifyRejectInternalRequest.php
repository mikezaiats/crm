<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyRejectInternalRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $user;

    public $order_type;

    public $source;

    public $lang;

    public function __construct($order, $user)
    {
        $this->order = $order;
        $this->user = $user->getUserHolderName();
        $this->order_type = $order->orderType->name;

        $this->lang = $user->language->abbreviation ?? 'en';

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_reject_internal_request');
    }
}
