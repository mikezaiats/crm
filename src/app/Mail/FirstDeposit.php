<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FirstDeposit extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $app_id;

    public $userObj;

    public $transaction_date;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $transaction, $lang = 'en')
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->subject = trans('emails.first_deposit_subject', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->userObj = $userObj;
        $this->user_name = $userObj->getUserHolderName();
        $this->app_id = $userObj->application_id;
        $this->transaction_date = $transaction->created_at;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.first_deposit');
    }
}
