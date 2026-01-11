<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewTicketCreated extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $ticket_number;

    public $client_name;

    public $ticket_category;

    public $ticket_details;

    public $lang;

    public $ticket;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($ticket, $lang = 'en')
    {
        $ticket_number = $ticket->number;
        $first_name = $ticket->user->first_name;
        $last_name = $ticket->user->last_name;
        $client_name = $first_name.' '.$last_name;
        $this->client_name = $client_name;
        $this->ticket_number = $ticket_number;
        $this->ticket_category = $ticket->subject->subject;
        $this->ticket_details = $ticket->description;
        $this->subject = trans('emails.new_ticket_number', [], $lang)."($ticket_number)".'  '.trans('emails.from').'  '.$client_name;
        $this->lang = $lang;
        $this->ticket = $ticket;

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
        return $this->view('emails.notifications.user_new_ticket');
    }
}
