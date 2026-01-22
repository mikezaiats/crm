<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewSyncDemoAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $email;

    public $password;

    public $source;

    public $support_email;

    public $lang;

    public $orgPassword;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $affiliateWebsitesName, $orgPassword, $lang = 'en')
    {
        $this->subject = trans('emails.welcome_s', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $userObj['first_name'];
        $this->email = $userObj['email'];
        $this->password = $userObj['password'];
        $this->support_email = site_config('site_support_email', $affiliateWebsitesName);
        $this->orgPassword = $orgPassword;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.new_sync_demo_account');
    }
}
