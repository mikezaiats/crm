<?php

namespace App\Mail;

use App\Helpers\WithdrawalLimitHelper;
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

    public $paymentGatewayName;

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

        $this->informTransactionLimitReached = $this->shouldNotifyLimitReached($transaction);
        $this->paymentGatewayName = $transaction?->paymentGateway?->name;
    }

    protected function shouldNotifyLimitReached($transaction): bool
    {
        if (!$transaction || !$transaction->transactionType || !$transaction->paymentGateway) {
            return false;
        }

        if (strtolower($transaction->transactionType->name) !== 'withdrawal') {
            return false;
        }

        $limitCheck = WithdrawalLimitHelper::checkWithdrawalLimit(
            $transaction->paymentGateway->id,
            $transaction->user_id,
            0, // Just checking if limit is reached
            $transaction->req_currency
        );

        $isLimitReached = !$limitCheck['allowed'];
        $isNotError = !($limitCheck['error'] ?? false);
        $shouldNotify = $limitCheck['notify_on_limit_reached'] ?? false;

        return $isLimitReached && $isNotError && $shouldNotify;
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
