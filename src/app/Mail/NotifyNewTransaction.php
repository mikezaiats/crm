<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewTransaction extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $transaction_type;

    public $payment_gateway;

    public $lang;

    public $amount;

    public $currency;

    public $client_name;

    public $source;

    public $account_number = null;

    public $account_name = null;

    public $account_manager_name = null;

    public $trading_platform_name = null;

    public $comment = null;

    public $status = null;

    public $creator = null;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($transaction, $lang = 'en', $creator)
    {
        $this->creator = $creator->full_name ?? null;

        $this->client_name = $transaction->user->getUserHolderName();

        $transaction_type = $transaction->transactionType->name ?? null;

        $this->transaction_type = $transaction_type;

        $this->comment = $transaction->comment ?? null;

        $this->status = Transaction::$statuses[$transaction->status];

        $this->account_manager_name = $transaction->accountManager?->mainUser?->full_name ?? null;

        $this->payment_gateway = $transaction->isWhitelabel()
            ? $transaction->extra_details['whitelabel_name'] . ' ' . __('content.whitelabel')
            : $transaction->paymentGateway?->name;

        $this->amount = $transaction->rec_amount ?: $transaction->req_amount;

        $this->currency = $transaction->recCurrency?->code ?: $transaction->reqCurrency?->code;

        if ($transaction->isWhitelabel()) {
            $this->account_number = $transaction->extra_details['whitelabel_account_number'] ?? null;
            $this->account_name = $transaction->extra_details['whitelabel_account_name'] ?? null;
            $this->trading_platform_name = $transaction->extra_details['whitelabel_trading_platform_name'] ?? null;
        }

        $this->lang = $lang;

        $this->subject = trans('emails.mt_action_s', ['transaction_type' => str_replace('_', ' ', $transaction_type)], $lang);

        $this->source = source_host($transaction->application->getLeadSource());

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
        return $this->view('emails.notifications.mt_account_action');
    }
}
