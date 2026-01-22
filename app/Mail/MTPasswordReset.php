<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MTPasswordReset extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $client;

    public $client_name;

    public $password;

    public $login;

    public $userObj;

    public $lang;

    public $password_type;

    public $content_1;

    public $content_2;

    public $content_3;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($client, $client_name, $password, $login, $userObj, $userLocale, $password_type, $source)
    {
        $this->subject = __('emails.password_reset_subject', [], $userLocale);
        $this->lang = $userLocale;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->client = $client;
        $this->client_name = $client_name;
        $this->password = $password;
        $this->login = $login;
        $this->userObj = $userObj;
        $this->password_type = $password_type;

        $dashboard_url = $source . route('dashboard', [], false);

        $accounts_page_url = $source . route('view-accounts', [], false);
        $type = $password_type == '1' ? 'master' : 'investor';

        if ($client) {
            if ($type == 'investor') {
                $this->content_1 = __('emails.investor_password_reset_client_content_1', ['ACCOUNT_NUMBER' => $login], $userLocale);
            } else {
                $this->content_1 = __('emails.master_password_reset_client_content_1', ['ACCOUNT_NUMBER' => $login], $userLocale);
            }
            $this->content_2 = __('emails.password_reset_client_content_2', [], $userLocale);
            $this->content_3 = __('emails.password_reset_client_content_3', ['DASHBOARD_LINK' => $dashboard_url], $userLocale);
        } else {
            if ($type == 'investor') {
                $this->content_1 = __('emails.investor_password_reset_admin_content_1', ['ACCOUNT_NUMBER' => $login], $userLocale);
                $this->content_2 = __('emails.investor_password_reset_admin_content_2', ['NEW_INVESTOR_PASSWORD' => $password], $userLocale);
            } else {
                $this->content_1 = __('emails.master_password_reset_admin_content_1', ['ACCOUNT_NUMBER' => $login], $userLocale);
                $this->content_2 = __('emails.master_password_reset_admin_content_2', ['NEW_MASTER_PASSWORD' => $password], $userLocale);
            }
            $this->content_3 = __('emails.password_reset_admin_content_3', ['DASHBOARD_LINK' => $dashboard_url, 'ACCOUNTS_PAGE' => $accounts_page_url], $userLocale);
        }
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.change_mt_password');
    }
}
