<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyAccountManagerOnFailedDeposits extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    public $transaction;

    public $locale;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($failed_trans, $locale = 'en')
    {
        $this->transaction = $failed_trans;
        $this->locale = $locale;

        $this->source = source_host($failed_trans->application->getLeadSource());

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
        return $this->view('emails.admin.notify_account_manager_on_failed_deposit');
    }
}
