<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveOpenMtAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $account_data;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($account_data, $lang = 'en')
    {
        $this->account_data = $account_data;

        $this->subject = trans('emails.open_real_account', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($account_data['source']);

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
        return $this->view('emails.members.approve_open_mt_account');
    }
}
