<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderComplaint extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $complaint;

    public $lang;

    public $source;

    public function __construct($complaint)
    {
        $this->complaint = $complaint;

        $this->user = $complaint->user->getUserHolderName();

        $this->lang = $complaint->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_cs_complaint_subject', [], $this->lang);

        $this->source = source_host($complaint->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_order_complaint');
    }
}
