<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscribeGlobalRamadanCampaignMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $name;

    public $lang;

    public $source;

    public $metadata;

    public function __construct($user, $lang = 'en')
    {
        $this->name = $user->getUserHolderName();

        $this->lang = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.subscribe_global_ramadan_campaign')
            ->subject(__('emails.global_ramadan_campaign_subject', [], $this->lang))
            ->locale($this->lang);
    }
}
