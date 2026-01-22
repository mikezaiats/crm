<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SeminarLead extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $contact_lead;

    public $lang;

    public $source;

    public function __construct($contact_lead, $lang = 'en')
    {
        $this->contact_lead = $contact_lead;
        $this->subject = trans_config('company_name');
        $this->lang = $lang;

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.seminar_lead_email');
    }
}
