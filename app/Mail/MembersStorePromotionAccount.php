<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MembersStorePromotionAccount extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $login;

    public $password;

    public $inv_password;

    public $server_name;

    public $mt_group_name;

    public $platform_name;

    public $promotion_name;

    public $source;

    public $lang;

    public $user_name;

    public $email_banner;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(User $user, $email_data)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.open_real_s', [], $this->lang);

        $this->login = $email_data['login'];

        $this->password = $email_data['password'];

        $this->inv_password = $email_data['inv_password'];

        $this->server_name = $email_data['server_name'];

        $this->mt_group_name = $email_data['mt_group_name'];

        $this->platform_name = $email_data['platform_name'];

        $promotion = $email_data['promotion'];

        $this->promotion_name = $promotion->name;

        $email_banner = null;
        if ($promotion->email_banner) {
            $email_banner = asset('storage/promotions/'. $promotion->email_banner);
        }
        $this->email_banner = $email_banner;

        $this->user_name = $user->full_name;

        $this->source = source_host($user->application->getLeadSource());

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
        return $this->view('emails.members.promotion');
    }
}
