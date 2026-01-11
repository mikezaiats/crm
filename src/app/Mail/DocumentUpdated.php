<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentUpdated extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $document_type;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj, $document_type, $lang = 'en')
    {
        $this->subject = trans('emails.new_doc_updated', [], $lang);
        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user = $userObj;
        $this->document_type = $document_type;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.user_update_document');
    }
}
