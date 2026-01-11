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

    public $summary; // added for detailed summary

    public $lang;

    public $source;

    public $metadata;

    /**
     * @param  $status  ('success', 'failed', 'completed')
     * @param  $errorMessage  string|null
     * @param  $summary  array|null ['total' => int, 'success' => int, 'fails' => int, 'fail_details' => array]
     */
    public function __construct($user, $status, $errorMessage = null, $summary = null)
    {
        $this->user = $user;
        $this->status = $status;
        $this->errorMessage = $errorMessage;
        $this->summary = $summary;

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
                'summary' => $this->summary,
            ])
            ->subject(__('emails.import_status_subject'));
    }
}
