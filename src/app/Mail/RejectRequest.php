<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectRequest extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $order;

    public $comment;

    public $lang;

    public $source;

    public function __construct($userObj, $order, $comment, $lang = 'en')
    {
        $this->subject = trans('emails.reject_request', [], $lang);
        $this->lang = $lang;

        $this->user_name = $userObj->getUserHolderName();
        $this->order = $order;
        $this->comment = $comment;
        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.reject_request');
    }
}
