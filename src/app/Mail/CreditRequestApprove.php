<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreditRequestApprove extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $transaction;

    public $currency;

    public $receiver_login;

    public $amount;

    public $lang;

    public $source;

    public $comment;

    public function __construct($transaction, $currency, $receiver_login)
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->lang = $transaction->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.approve_credit_subject', [], $this->lang);

        $this->source = source_host($transaction->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $transaction->comment;

        $this->transaction = $transaction;
        $this->currency = $currency;
        $this->receiver_login = $receiver_login;
        $this->amount = $transaction->req_amount;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.credit_request_approve');
    }
}
