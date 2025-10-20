<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewOrder extends Mailable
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
    public function __construct($order, $lang)
    {
        $order_type = $order->orderType->name;
        $this->subject = trans('emails.mt_order_s', ['order_type' => $order_type], $lang);
        $this->lang = $lang;

        $this->source = source_host($order->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->client_name = $order->user->getUserHolderName();
        $this->order_type = $order_type;
        $this->statuses = Order::$statuses;
        $this->order_status = $order->status;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.notifiy_new_order');
    }
}
