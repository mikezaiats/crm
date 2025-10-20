<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberCreateComplaintJO extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $complaint;

    public $subject;

    public $number;

    public $date_issue;

    public $phone;

    public $email;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint)
    {
        $this->subject = trans('emails.user_complaint_received_title').' '."($complaint->number)";

        $this->lang = $complaint->user->language->abbreviation ?? 'en';

        $this->source = source_host($complaint->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->complaint = $complaint;
        $this->subject = $complaint->subject->subject;
        $this->number = $complaint->number;
        $this->date_issue = $complaint->date_issue;
        $this->phone = $complaint->user->phone;
        $this->email = $complaint->user->email;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.create_complaint_jo');
    }
}
