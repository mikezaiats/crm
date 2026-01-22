<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WebinarLead extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $webinar_user;

    public $lang;

    public $source;

    public function __construct($webinar_user, $account_manager, $lang = 'en')
    {
        $this->webinar_user = $webinar_user;
        $this->subject = trans_config('company_name');
        $this->lang = $lang;

        $this->source = source_host($account_manager->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.webinar_lead_email');
    }
}
