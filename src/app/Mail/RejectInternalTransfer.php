<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectInternalTransfer extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $mt_from_login;

    public $mt_to_login;

    public $transfer_amount;

    public $mt_from_curr;

    public $lang;

    public $comment;

    public $source;

    public function __construct($mt_from_login, $mt_to_login, $transfer_amount, $mt_from_curr, $transaction)
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->lang = $transaction->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.reject_internal_transfer_subject', [], $this->lang);

        $this->source = source_host($transaction->application->getLeadSource());

        $this->comment = $transaction->comment;

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->mt_from_login = $mt_from_login;

        $this->mt_to_login = $mt_to_login;

        $this->transfer_amount = $transfer_amount;

        $this->mt_from_curr = $mt_from_curr;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.reject_internal_transfer');
    }
}
