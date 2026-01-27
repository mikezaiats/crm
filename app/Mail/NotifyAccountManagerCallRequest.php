<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyAccountManagerCallRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $userObject;

    public $lang;

    public $source;

    public $date;

    public $time;

    public $email_type;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObject, $date, $lang = 'en')
    {
        $this->subject = trans('emails.call_request_subject', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObject->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->email_type = 'call_request';

        $this->userObject = $userObject;

        $this->date = Carbon::create($date)->format('Y-m-d');

        $this->time = Carbon::create($date)->format('H:i');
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
