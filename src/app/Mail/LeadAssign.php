<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LeadAssign extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $first_name;

    public $last_name;

    public $email;

    public $lang;

    public $source;

    public function __construct($user, $first_name, $last_name, $email, $lang = 'en')
    {
        $this->subject = trans('emails.assigned', [], $lang);

        $this->lang = $lang;

        $this->first_name = $first_name;

        $this->last_name = $last_name;

        $this->email = $email;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.lead_assign_email');
    }
}
