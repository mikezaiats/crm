<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyCsToReviewApplications extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $orders;

    public $lang;

    public $source;

    public function __construct($orders)
    {
        $this->orders = $orders;

        $this->lang = $orders->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_cs_to_review_applications_subject', [], $this->lang);

        $this->source = source_host($orders->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_cs_to_review_applications');
    }
}
