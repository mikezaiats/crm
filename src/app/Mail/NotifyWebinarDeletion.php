<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyWebinarDeletion extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $webinar;

    public $user;

    public $lang;

    public $source;

    public $date;

    public $time;

    public function __construct($webinar, $user, $lang)
    {
        $this->webinar = $webinar;
        $this->user = $user->getUserHolderName();
        $this->lang = $lang;
        $this->date = date('d/m/Y', strtotime($webinar->start_time));
        $this->time = date('H:i:s', strtotime($webinar->start_time));

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_webinar_deletion');
    }
}
