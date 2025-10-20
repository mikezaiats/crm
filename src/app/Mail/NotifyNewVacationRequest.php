<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewVacationRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $manager;

    public $source;

    public $requester;

    public $manager_dashboard;

    public $lang;

    public function __construct($order, $manager)
    {
        $this->order = $order;
        $this->requester = $order->user->getUserHolderName();
        $this->manager = $manager->getUserHolderName();
        $this->manager_dashboard = $manager->application->getLeadSource() . '/dashboard';

        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_vacation_request');
    }
}
