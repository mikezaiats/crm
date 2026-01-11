<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectExtraDocumentOrder extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $type;

    public $comment;

    public $lang;

    public $source;

    public function __construct($userObj, $type, $comment, $lang = 'en')
    {
        $this->type = $type;
        $this->user_name = $userObj->getUserHolderName();
        $this->subject = trans('emails.reject_request', [], $lang);
        $this->lang = $lang;
        $this->comment = $comment;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.reject_extra_documents');
    }
}
