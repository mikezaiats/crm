<?php

namespace App\Mail;

use App\Models\MtAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MtAccountWithdraw extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $message_content;

    public $lang;

    public $source;

    public $userName;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public $amount, public $currency, public $login, public $user, public $transfer_to = null)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.mt_account_deposit_s', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->userName = $user?->getUserHolderName() ?? null;

        $receiver_mt_account = null;
        if ($this->transfer_to == 'wallet') {
            $this->message_content = 'mt_account_withdraw_to_wallet';
        } else {
            $receiver_mt_account = MtAccount::query()->find($this->transfer_to);
            if ($receiver_mt_account?->mtGroup?->account_type == 'wallet') {
                $this->message_content = 'mt_account_withdraw_to_wallet';
            } else {
                $this->message_content = 'mt_account_withdraw_to_mt_account';
            }
        }

        $this->message_content = __("emails.{$this->message_content}", ['login' => $this->login, 'amount' => $this->amount, 'currency' => $this->currency, 'to_login' => $receiver_mt_account?->login]);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.mt_account_withdraw');
    }
}
