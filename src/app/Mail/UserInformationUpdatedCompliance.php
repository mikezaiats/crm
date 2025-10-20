<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserInformationUpdatedCompliance extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $lang;

    public $source;

    public function __construct($userObj, $lang = 'en')
    {
        $this->user = $userObj;
        $this->subject = trans('emails.new_information_updated', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.user_update_information_compliance');
    }
}
