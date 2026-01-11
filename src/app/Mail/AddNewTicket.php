<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AddNewTicket extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $ticket_number;

    public $ticket_category;

    public $ticket_details;

    public $lang;

    public $source;

    public function __construct($userObj, $ticket_number, $ticket_category, $ticket_details, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();
        $this->ticket_number = $ticket_number;
        $this->ticket_category = $ticket_category;
        $this->ticket_details = $ticket_details;

        $this->subject = trans('emails.ticket_number', [], $lang)."($ticket_number)";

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
        return $this->view('emails.admin.add_new_ticket');
    }
}
