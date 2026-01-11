<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReOpenTicket extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $ticket_number;

    public $ticket_details;

    public $client_name;

    public $ticket_id;

    public $lang;

    public $ticket_category;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($ticket_number, $ticket_details, $client_name, $ticket_id, $ticket_category, $lang = 'en')
    {
        $this->ticket_number = $ticket_number;
        $this->ticket_details = $ticket_details;
        $this->ticket_id = $ticket_id;
        $this->lang = $lang;
        $this->ticket_category = $ticket_category;
        $this->client_name = $client_name;
        $this->subject = trans('emails.reopen_ticket_number', [], $lang).' '."($ticket_number)".' '.trans('emails.from').' '.$client_name;

        $this->source = source_host();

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
        return $this->view('emails.notifications.user_reopen_ticket');
    }
}
