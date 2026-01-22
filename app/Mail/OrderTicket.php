<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderTicket extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $ticket;

    public $lang;

    public $source;

    public function __construct($ticket)
    {
        $this->ticket = $ticket;
        $this->user = $ticket->user->getUserHolderName();
        $this->lang = $ticket->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_cs_ticket_subject', [], $this->lang);

        $this->source = source_host($ticket->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_order_ticket');
    }
}
