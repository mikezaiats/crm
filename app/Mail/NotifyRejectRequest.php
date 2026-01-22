<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyRejectRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $user;

    public $order_type;

    public $user_reject;

    public $order_details;

    public $comment;

    public $lang;

    public $source;

    public function __construct($order, $user_reject, $comment)
    {
        $this->order = $order;
        $this->comment = $comment;
        $this->user_reject = $user_reject->getUserHolderName();
        $this->order_type = $order->orderType->name;
        $this->user = $order->user->getUserHolderName();

        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.reject_request', [], $this->lang);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_order_reject');
    }
}
