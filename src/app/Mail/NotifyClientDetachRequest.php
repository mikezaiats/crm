<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyClientDetachRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $client_name;

    public $source;

    public $lang;

    public function __construct($order)
    {
        $this->order = $order;
        $this->client_name = $order->user->getUserHolderName();

        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_client_detach_request', [], $this->lang);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_client_detach_request');
    }
}
