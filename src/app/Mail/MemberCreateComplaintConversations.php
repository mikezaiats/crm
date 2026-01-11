<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberCreateComplaintConversations extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $complaint;

    public $client_name;

    public $complaint_number;

    public $complaint_id;

    public $complaint_category;

    public $complaint_details;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint)
    {
        $first_name = $complaint->user->first_name;
        $last_name = $complaint->user->last_name;

        $client_name = $first_name . ' ' . $last_name;
        $complaint_number = $complaint->number;
        $complaint_id = $complaint->id;
        $complaint_category = $complaint->subject->subject;
        $complaint_details = $complaint->description;

        $this->client_name = $client_name;
        $this->complaint_number = $complaint_number;
        $this->complaint_id = $complaint_id;
        $this->complaint_category = $complaint_category;
        $this->complaint_details = $complaint_details;

        $this->subject = trans('emails.complaint_number') . "($complaint->number)" . '  ' . trans('emails.from') . '  ' . $client_name;

        $this->lang = $complaint->user->language->abbreviation ?? 'en';

        $this->source = source_host($complaint->user->application->getLeadSource());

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
        return $this->view('emails.members.create_complaint_conversation');
    }
}
