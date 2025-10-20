<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectWithdrawal extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $amount;

    public $currency;

    public $login;

    public $comment;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $comment, $lang = 'en')
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->user_name = $userObj->getUserHolderName();

        $this->comment = $comment;

        $this->subject = trans('emails.general_reject_withdrawal', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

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
        return $this->view('emails.admin.reject_withdraw');
    }
}
