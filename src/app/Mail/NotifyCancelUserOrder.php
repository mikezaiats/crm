<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyCancelUserOrder extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $user_name;

    public $source;

    public $lang;

    public function __construct($order)
    {
        $this->order = $order;
        $this->user_name = $order->user->getUserHolderName();

        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_cancel_request', [], $this->lang);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_user_cancel_order');
    }
}
