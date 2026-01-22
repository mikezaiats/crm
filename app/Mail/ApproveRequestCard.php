<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveRequestCard extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $comment;

    public function __construct($order, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.approve_request_card', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($order->application->getLeadSource());

        $this->comment = $comment;

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.approve_request_card');
    }
}
