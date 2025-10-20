<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AddNewComplaint extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $complaint_number;

    public $complaint_category;

    public $complaint_details;

    public $lang;

    public $source;

    public function __construct($userObj, $complaint_number, $complaint_category, $complaint_details, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();
        $this->complaint_number = $complaint_number;
        $this->complaint_category = $complaint_category;
        $this->complaint_details = $complaint_details;

        $this->subject = trans('emails.complaint_number', [], $lang) . "($complaint_number)";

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
        return $this->view('emails.admin.add_new_complaint');
    }
}
