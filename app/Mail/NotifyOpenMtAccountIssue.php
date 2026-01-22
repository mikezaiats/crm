<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyOpenMtAccountIssue extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $lang;

    public $error_msg;

    public $debug;

    public $group_obj;

    public $comment;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $lang = 'en', $error_msg = null, $debug = null, $group_obj = null, $comment = null)
    {
        $this->user = $userObj;
        $this->subject = trans('emails.open_mt_account_issue', [], $lang);
        $this->lang = $lang;
        $this->error_msg = $error_msg;
        $this->debug = $debug;
        $this->group_obj = $group_obj;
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
        return $this->view('emails.notifications.notify_open_mt_account_issue');
    }
}
