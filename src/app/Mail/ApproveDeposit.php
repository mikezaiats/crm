<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveDeposit extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $comment;

    public $source;

    public $userObj;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $comment = null, $lang = 'en')
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->userObj = $userObj;

        $this->user_name = $userObj->getUserHolderName();

        $this->subject = trans('emails.deposit_successful', [], $lang);

        $this->lang = $lang;

        $this->comment = $comment;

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
        return $this->view('emails.admin.approve_deposit');
    }
}
