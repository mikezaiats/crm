<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveWithdrawalCheque extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $comment;

    public $source;

    public function __construct($user, $comment, $lang = 'en')
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->subject = trans('emails.general_success_withdrawal', [], $lang);
        $this->lang = $lang;
        $this->comment = $comment;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $user->getUserHolderName();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.user_successful_withdrawal_cheque');
    }
}
