<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ChangeFinancialInformationNotifyCS extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $status;

    public $comment;

    public $financial_information_link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($application, $status, $comment = null)
    {
        $user_name = $application->mainUser->getUserHolderName();
        $app_id = $application->appIdentifierId();

        $this->user_name = "$user_name ( $app_id )";
        $this->lang = 'en';

        $this->status = $status;

        $this->comment = $comment;

        $this->subject = trans('emails.financial_information_changed_cs_email_subject', [
            'status' => ucfirst($status),
        ], $this->lang);

        $this->source = source_host($application->getLeadsource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->financial_information_link = route('manage-applications.show', [$application->id, 'financial']);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.change_financial_information_notify_cs');
    }
}
