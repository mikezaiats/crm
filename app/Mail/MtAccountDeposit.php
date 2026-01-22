<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MtAccountDeposit extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $amount;

    public $currency;

    public $login;

    public $lang;

    public $source;

    public $user_name;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($amount, $currency, $login, $user)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.mt_account_deposit_s', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->amount = $amount;

        $this->currency = $currency;

        $this->login = $login;

        $this->user_name = $user?->getUserHolderName() ?? null;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.mt_account_deposit');
    }
}
