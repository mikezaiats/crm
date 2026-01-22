<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveRequestInstrument extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $order;

    public $symbol;

    public $lang;

    public $source;

    public $comment;

    public function __construct($userObj, $order, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.approve_request_instrument', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $comment;

        $this->user_name = $userObj->getUserHolderName();
        $this->order = $order;
        $this->symbol = $order->extra_data['symbol'] ?? '';
    }

    public function build()
    {
        return $this->view('emails.admin.approve_request_instrument');
    }
}
