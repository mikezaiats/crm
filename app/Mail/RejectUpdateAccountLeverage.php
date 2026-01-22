<?php

namespace App\Mail;

use App\Models\AccountForm;
use App\Models\AffiliateWebsite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectUpdateAccountLeverage extends Mailable
{
    use Queueable;
    use SerializesModels;
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $comment;

    public $lang;

    public $leverage_terms;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $comment, $lang = 'en')
    {
        $this->user_name = $userObj->getUserHolderName();
        $this->comment = $comment;
        $this->subject = trans('emails.request_leverage', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $source = $userObj->application->getLeadSource();

        $leverage_terms = null;
        $affiliate_website_id = AffiliateWebsite::query()->where('name', $source)->value('id');
        $leverage_terms_file = AccountForm::query()->whereJsonContains('websites', (string) $affiliate_website_id)->where('key', 'leverage-change-terms')->get();
        if ($leverage_terms_file) {
            $leverage_terms = AccountForm::getTranslatedContent($leverage_terms_file, $lang)->pluck('file')->first();
        }

        $this->leverage_terms = $leverage_terms;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.reject_update_account_levarage');
    }
}
