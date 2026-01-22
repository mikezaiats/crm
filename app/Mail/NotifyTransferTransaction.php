<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyTransferTransaction extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $transaction_type;

    public $payment_gateway;

    public $lang;

    public $account_number;

    public $amount;

    public $currency;

    public $client_name;

    public $withdrawal_percentage;

    public $user_app_id;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(
        $payment_gateway,
        $login,
        $amount,
        $currency,
        $user,
        $lang = 'en',
        $withdrawal_percentage = null,
        $user_app_id = null
    ) {
        $transaction_type = 'Transfer Funds';
        $this->transaction_type = $transaction_type;
        $this->client_name = $user->getUserHolderName();
        $this->payment_gateway = $payment_gateway;
        $this->account_number = $login;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->subject = trans('emails.mt_action_s', ['transaction_type' => str_replace('_', ' ', $transaction_type)], $lang);
        $this->lang = $lang;

        if ($withdrawal_percentage && $withdrawal_percentage < 20 || $withdrawal_percentage > 50) {
            $this->user_app_id = $user_app_id;
            $this->withdrawal_percentage = $withdrawal_percentage;
        }

        $this->source = source_host($user->application->getLeadSource());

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
