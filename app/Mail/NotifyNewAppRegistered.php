<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewAppRegistered extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $account_type;

    public $lang;

    public $source;

    public $account_manager_name;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->subject = trans('emails.new_application');

        $this->lang = $user->language->abbreviation ?? 'en';

        $this->user = $user;

        $this->source = source_host($user->application->getLeadSource());

        $this->account_manager_name = User::getAccountManager($user?->application_id)?->full_name ?? null;

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.new_app_registered');
    }
}
