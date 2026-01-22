<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewComplaintCreated extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $complaint_number;

    public $client_name;

    public $complaint_category;

    public $complaint_details;

    public $lang;

    public $complaint;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint, $lang = 'en')
    {
        $complaint_number = $complaint->number;
        $client_name = $complaint->user->full_name;

        $this->client_name = $client_name;
        $this->complaint_number = $complaint_number;
        $this->complaint_category = $complaint->subject->subject;
        $this->complaint_details = $complaint->description;
        $this->subject = trans('emails.new_complaint_number', [], $lang)."($complaint_number)".'  '.trans('emails.from').'  '.$client_name;
        $this->lang = $lang;

        $this->source = source_host($complaint->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
        $this->complaint = $complaint;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.user_new_complaint');
    }
}
