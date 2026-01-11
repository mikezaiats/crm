<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MemberCreateTicket extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $ticket;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($ticket)
    {
        $this->subject = trans('emails.user_ticket_received_title').' '."($ticket->number)";

        $this->lang = $ticket->user->language->abbreviation ?? 'en';

        $this->source = source_host($ticket->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->ticket = $ticket;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.create_ticket');
    }
}
