<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberCreateTicketConversations extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $ticket;

    public $client_name;

    public $ticket_number;

    public $ticket_id;

    public $ticket_category;

    public $ticket_details;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($ticket, $lang = 'en')
    {
        $first_name = $ticket->user->first_name;
        $last_name = $ticket->user->last_name;

        $client_name = $first_name.' '.$last_name;
        $ticket_number = $ticket->number;
        $ticket_id = $ticket->id;
        $ticket_category = $ticket->subject->subject;
        $ticket_details = $ticket->description;

        $this->client_name = $client_name;
        $this->ticket_number = $ticket_number;
        $this->ticket_id = $ticket_id;
        $this->ticket_category = $ticket_category;
        $this->ticket_details = $ticket_details;

        $this->subject = trans('emails.ticket_number')."($ticket->number)".'  '.trans('emails.from').'  '.$client_name;

        $this->lang = $lang;

        $this->source = source_host($ticket->user->application->getLeadSource());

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
        return $this->view('emails.members.create_ticket_conversation');
    }
}
