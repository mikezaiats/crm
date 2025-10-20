<?php

namespace App\Mail;

use App\Models\AccountForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Fluent;
use App\Models\AffiliateWebsite;
use Illuminate\Queue\SerializesModels;
use App\Enums\MtGroupAllowLeverageOptions;

class ApproveUpdateAccountLeverage extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $login;

    public $leverage;

    public $source;

    public $leverage_terms;

    public $has_dynamic_leverage;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.successfully_leverage', [], $lang);

        $this->lang = $lang;

        $user = $order->user;

        $extraData = $order->extra_data;

        $this->has_dynamic_leverage = $order->mtAccount->mtGroup->allow_change_leverage == MtGroupAllowLeverageOptions::YES_INSTANT->value;

        $this->user_name = $user->getUserHolderName();

        $this->login = $order->mtAccount->login;

        $this->leverage = $extraData['leverage'];

        $lead_source = $user->application->getLeadSource();

        $this->source = source_host($lead_source);

        $this->comment = $comment;

        $this->metadata = [
            'source' => $this->source,
        ];

        $affiliate_website_id = AffiliateWebsite::query()->where('name', $lead_source)->value('id');

        if ($this->has_dynamic_leverage) {
            $leverage_terms = AccountForm::query()
            ->translated(locale: $lang)
            ->whereJsonContains('websites', (string) $affiliate_website_id)
            ->where(function ($query) use ($user) {
                $query->whereJsonContains('countries', 'all')
                    ->orWhereJsonContains('countries', $user->country_id);
            })->whereIn('key', [
                'leverage-change-terms',
                'dynamic-leverage-terms-and-conditions'
            ])
            ->pluck('file', 'key')
            ->all();

            $this->leverage_terms = new Fluent($leverage_terms);
        }
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.approve_update_account_levarage');
    }
}
