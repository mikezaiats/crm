<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InternalTransfer extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $mt_from_login;

    public $mt_to_login;

    public $transfer_amount;

    public $mt_from_curr;

    public $source;

    public $user;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mt_from_login, $mt_to_login, $transfer_amount, $mt_from_curr, $user)
    {
        $this->mt_from_login = $mt_from_login;
        $this->mt_to_login = $mt_to_login;
        $this->transfer_amount = $transfer_amount;
        $this->mt_from_curr = $mt_from_curr;

        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.mt_account_deposit_s', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource() ?? null);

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
        return $this->view('emails.notifications.add_mt_fund_transfer');
    }
}
