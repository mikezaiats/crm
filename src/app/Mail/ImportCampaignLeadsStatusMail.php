<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ImportCampaignLeadsStatusMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $status;

    public $errorMessage;

    public $lang;

    public $source;

    public function __construct($user, $status, $errorMessage = null)
    {
        $this->user = $user;

        $this->status = $status;

        $this->errorMessage = $errorMessage;

        $this->lang = $user->language->abbreviation ?? 'en';

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.import_campaign_leads_status_status')
            ->with([
                'user_name' => $this->user->getUserHolderName(),
                'status' => $this->status,
                'error_message' => $this->errorMessage,
            ])
            ->subject(__('emails.import_status_subject'));
    }
}
