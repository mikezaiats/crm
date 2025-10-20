<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ChangeFinancialInformationNotifyClient extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $financial_information_link;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        $this->user_name = $application->mainUser->getUserHolderName();

        $this->lang = $application->mainUser->language->abbreviation ?? 'en';

        $this->subject = trans('emails.financial_information_changed_email', [], $this->lang);

        $this->source = source_host($application->getLeadsource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->financial_information_link = $this->source . route('financial-information', [], false);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.change_financial_information_notify_user');
    }
}
