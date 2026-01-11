<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyAgentDetachRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $client_name;

    public $mt_account;

    public $mam_account;

    public $agent_name;

    public $source;

    public function __construct($order, $mt_account, $mam_account, $account_referral, $locale)
    {
        $this->order = $order;
        $this->mt_account = $mt_account->login;
        $this->mam_account = $mam_account;
        $this->agent_name = $account_referral->getUserHolderName();
        $this->locale = $locale;
        $this->client_name = $order->user->getUserHolderName();
        $this->subject = trans('emails.notify_agent_detach_request', [], $locale);

        $this->source = source_host($order->user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.notify_agent_detach_request');
    }
}
