<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AnnouncementEmails extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $content;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($subject, $content, $source, $lang = 'en')
    {
        $this->subject = $subject;
        $this->content = $content;

        $this->lang = $lang;

        $this->source = source_host($source);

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
        return $this->view('emails.notifications.announcment_email');
    }
}
