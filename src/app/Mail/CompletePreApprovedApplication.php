<?php

namespace App\Mail;

use App\Models\AccountForm;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompletePreApprovedApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $ingot_forms;

    public $source;

    public $user;

    public $name;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $lang = 'en')
    {
        $this->ingot_forms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => [
                'terms-and-conditions',
                'client-agreement',
            ]],
            'select_arr' => ['file', 'key'],
            'with_relations' => ['translations'],

        ]), $lang)->pluck('file', 'key')->toArray();

        $this->user = $user;

        $this->name = $user->getUserHolderName();

        $this->subject = trans('emails.complete_account_pre_approved_s', [], $lang);

        $this->lang = $lang;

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
        return $this->view('emails.members.user_complete_account_pre_approved');
    }
}
