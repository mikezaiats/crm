<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyUserCallRequestStatus extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $userObject;

    public $lang;

    public $source;

    public $status;

    public $email_type;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObject, $status, $lang = 'en')
    {
        $this->email_type = 'call_request_status';

        $this->status = ($status == '1') ? __('content.approved') : __('content.rejected');

        $this->userObject = $userObject;

        $this->subject = trans('emails.call_request_status_subject', [
            'STATUS' => $this->status,
        ], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObject->application->getLeadSource());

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
        return $this->view('emails.notifications.notify_account_manager_call_request');
    }
}
