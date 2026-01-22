<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WalletTransferWithdraw extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $rec_user_name;

    public $amount;

    public $currency;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($wallet_trasns, $lang = 'en')
    {
        $this->subject = trans('emails.transfer_funds_wallet_withdraw_t', [], $lang);
        $this->lang = $lang;

        $this->user_name = $wallet_trasns->user->getUserHolderName();
        $this->rec_user_name = $wallet_trasns->appWallet->application->mainUser->getUserHolderName();

        $this->amount = $wallet_trasns->rec_amount;
        $this->currency = $wallet_trasns->recCurrency->code;

        $this->source = source_host($wallet_trasns->application->getLeadSource());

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
        return $this->view('emails.members.transfer_funds_wallet_withdraw');
    }
}
