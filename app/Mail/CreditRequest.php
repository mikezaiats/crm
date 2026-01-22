<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreditRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $transaction;

    public $currency;

    public $amount;

    public $receiver_login;

    public $lang;

    public $source;

    public function __construct($transaction)
    {
        $this->lang = $transaction->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.credit_request_subject', [], $this->lang);

        $this->source = source_host($transaction->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->transaction = $transaction;
        $this->currency = $transaction->reqCurrency->code;
        $this->receiver_login = $transaction->recMtAccount?->login;
        $this->amount = $transaction->req_amount;
    }

    public function build()
    {
        return $this->view('emails.notifications.credit_request');
    }
}
