<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ComplianceApplicationApproval extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $user;

    public $lang;

    public $source;

    public function __construct($order)
    {
        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_compliance_order_subject', [], $this->lang);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->order = $order;

        $this->user = $order->user->getUserHolderName();
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_compliance_order_approval');
    }
}
