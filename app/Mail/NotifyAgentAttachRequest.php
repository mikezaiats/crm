<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class NotifyAgentAttachRequest extends Mailable
{
    public $order;

    public $client_name;

    public $mt_account;

    public $mam_account;

    public $agent_name;

    public $source;

    public $lang;

    public function __construct($order, $mt_account, $mam_account, $account_referral)
    {
        $this->lang = $order->user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.notify_agent_attach_request', [], $this->lang);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->order = $order;
        $this->agent_name = $account_referral->getUserHolderName();
        $this->mt_account = $mt_account;
        $this->mam_account = $mam_account;
        $this->client_name = $order->user->getUserHolderName();
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_agent_attach_request');
    }
}
