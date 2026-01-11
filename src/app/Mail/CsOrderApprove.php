<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CsOrderApprove extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $user_name;

    public $order_type;

    public $user_approve;

    public $order_details;

    public $lang;

    public $source;

    public $comment;

    public function __construct($order, $user_approve, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.notify_cs_order_subject', [], $lang);

        $this->lang = $lang;

        $this->comment = $comment;

        $this->order = $order;

        $this->user_approve = $user_approve->getUserHolderName();

        $this->order_type = $order->orderType->name;

        $this->user_name = $order->user->getUserHolderName();

        $this->source = source_host($order->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_cs_order_approval');
    }
}
