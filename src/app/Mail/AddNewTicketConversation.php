<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AddNewTicketConversation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $ticket_number;

    public $ticket_details;

    public $lang;

    public $source;

    public $ticket;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $ticket, $ticket_details, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();

        $ticket_number = $ticket->number;
        $this->ticket_number = $ticket_number;
        $this->ticket = $ticket;

        $this->ticket_details = $ticket_details;

        if ($ticket->status == '1') {
            $subject = 'emails.ticket_closed_subject';
        } elseif ($ticket->status == '6') {
            $subject = 'emails.ticket_inactive_closed_subject';
        } else {
            $subject = 'emails.subject_new_response_to_ticket';
        }

        $this->subject = trans($subject, [], $lang).' '."($ticket_number)";

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /*add-new-ticket-conversation
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.add_new_ticket_conversation');
    }
}
