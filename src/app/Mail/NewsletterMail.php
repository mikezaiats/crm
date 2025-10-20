<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class NewsletterMail extends Mailable
{
    public function __construct($html, $subject, $from)
    {
        $this->subject = $subject;
        $this->html = $html;
        $this->from = $from;
    }

    public function build()
    {
        return $this->markdown('emails.newsletter')
            ->subject($this->subject)
            ->with([
                'html' => $this->html,
            ]);
    }
}
