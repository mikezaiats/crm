<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewRequest extends Mailable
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
    public function __construct($new_order)
    {
        $order_type = $new_order->orderType->name;
        $this->client_name = $new_order->user->getUserHolderName();
        $this->order_type = $order_type;
        $this->statuses = Order::$statuses;
        $this->order_status = $new_order->status;
        $this->subject = trans('emails.mt_order_s', ['order_type' => $order_type]);
        $this->lang = $new_order->user->language->abbreviation ?? 'en';

        $this->source = source_host($new_order->user->application->getLeadSource());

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
        return $this->view('emails.notifications.notify_new_request');
    }
}
