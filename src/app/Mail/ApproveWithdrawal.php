<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveWithdrawal extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $comment;

    public $source;

    public $informTransactionLimitReached = false;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $comment = null, $lang = 'en', $transaction = null)
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->subject = trans('emails.general_success_withdrawal', [], $lang);

        $this->lang = $lang;

        $this->comment = $comment;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $userObj->getUserHolderName();

        if ($transaction && $transaction->transactionType && $transaction->paymentGateway) {
            $application = $transaction->application;
            $application->refresh();
            $this->informTransactionLimitReached =
                strtolower($transaction->transactionType->name) === 'withdrawal' &&
                strtolower($transaction->paymentGateway->slug) === 'ipay' &&
                $application->withdraw_via_ipay_counts === 3;
        }
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.user_succsesful_withdrawal');
    }
}
