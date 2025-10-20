<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectCreditRequest extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $transaction;

    public $currency;

    public $receiver_login;

    public $amount;

    public $comment;

    public $lang;

    public $source;

    public function __construct($transaction, $currency, $receiver_login, $comment)
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->lang = $transaction->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.reject_credit_subject', [], $this->lang);

        $this->transaction = $transaction;
        $this->currency = $currency;
        $this->receiver_login = $receiver_login;
        $this->amount = $transaction->req_amount;
        $this->comment = $comment;

        $this->source = source_host($transaction->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.credit_request_reject');
    }
}
