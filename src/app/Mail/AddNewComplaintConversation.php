<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AddNewComplaintConversation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $complaint_number;

    public $complaint_details;

    public $lang;

    public $source;

    public $complaint;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $complaint, $complaint_details, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();

        $complaint_number = $complaint->number;
        $this->complaint_number = $complaint_number;
        $this->complaint = $complaint;

        $this->complaint_details = $complaint_details;

        if ($complaint->status == '1') {
            $subject = 'emails.complaint_closed_subject';
        } elseif ($complaint->status == '6') {
            $subject = 'emails.complaint_inactive_closed_subject';
        } else {
            $subject = 'emails.subject_new_response_to_complaint';
        }

        $this->subject = trans($subject, [], $lang) . ' ' . "($complaint_number)";

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /*add-new-complaint-conversation
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.add_new_complaint_conversation');
    }
}
