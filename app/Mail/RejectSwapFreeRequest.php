<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectSwapFreeRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $lang;

    public $source;

    public $username;

    public $order_type;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order, $comment, $lang = 'en')
    {
        $this->subject = trans('emails.request_swap_free', [], $lang);
        $this->lang = $lang;

        $this->username = $order->user->full_name;
        $this->order_type = $order->orderType->name;
        $this->comment = $comment;

        $this->source = source_host($order->application->getLeadSource());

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
        return $this->view('emails.members.reject_request_swap_free');
    }
}
