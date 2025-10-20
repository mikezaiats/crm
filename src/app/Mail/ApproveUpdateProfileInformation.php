<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveUpdateProfileInformation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.approve_update_info_s', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $comment;

        $this->user_name = $userObj->getUserHolderName();
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.approve_update_profile_information');
    }
}
