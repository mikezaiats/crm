<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RequestTransferFund extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $transfer_from;

    public $transfer_to;

    public $transfer_amount;

    public $user_name;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->transfer_from = $data['transfer_from'];
        $this->transfer_to = $data['transfer_to'];
        $this->transfer_amount = $data['transfer_amount'];

        if (array_key_exists('user_name', $data)) {
            $this->user_name = $data['user_name'];
        }

        $this->subject = trans('emails.request_fund_transfer', [], 'en') . ' ' . date('h:i:s');

        $this->source = source_host();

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
        return $this->view('emails.notifications.new_mt_fund_request');
    }
}
