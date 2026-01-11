<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveNewIBOffer extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $lang;

    public $source;

    public $comment;

    public function __construct($userObj, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.existing_expo_order_step_1', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $comment;

        $this->user_name = $userObj->getUserHolderName();
    }

    public function build()
    {
        return $this->view('emails.members.approve_new_ib_offer');
    }
}
