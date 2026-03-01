<?php

namespace App\Mail;

use App\Models\AccountForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Fluent;

class MembersStoreRealAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $login;

    public $password;

    public $inv_password;

    public $new_account;

    public $server_name;

    public $mt_group_name;

    public $platform_name;

    public $lang;

    public $source;

    public $leverage_terms;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email_data, $user)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.open_real_s', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->login = $email_data['login'];
        $this->password = $email_data['password'];
        $this->inv_password = $email_data['inv_password'];
        $this->server_name = $email_data['server_name'];
        $this->mt_group_name = $email_data['mt_group_name'];
        $this->platform_name = $email_data['platform_name'];

        $leverage_terms = AccountForm::query()
            ->translated(locale: $this->lang)
            ->whereJsonContains('websites', (string) $user->application?->affiliate_website_id)
            ->where(function ($query) use ($user) {
                $query->whereJsonContains('countries', 'all')
                    ->orWhereJsonContains('countries', $user->country_id);
            })->whereIn('key', [
                'leverage-change-terms',
                'dynamic-leverage-terms-and-conditions'
            ])->pluck('file', 'key')
            ->all();

        $this->leverage_terms = new Fluent($leverage_terms);
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.real');
    }
}
