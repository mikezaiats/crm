<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExtraDocumentsUpload extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $type;

    public $source;

    public $lang;

    public function __construct($user, $type, $lang = 'en')
    {
        $this->subject = trans('emails.become_'.$type, [], $lang);

        $this->lang = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->type = $type;
        $this->user = $user->getUserHolderName();
    }

    public function build()
    {
        return $this->view('emails.notifications.upload_extra_documents');
    }
}
