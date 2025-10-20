<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectRequestCard extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $order;

    public $comment;

    public $lang;

    public $source;

    public function __construct($order, $lang = 'en')
    {
        $this->subject = trans('emails.reject_request_card', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.reject_request_card');
    }
}
