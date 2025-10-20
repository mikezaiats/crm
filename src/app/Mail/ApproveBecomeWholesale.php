<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApproveBecomeWholesale extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(public object $user, $lang = 'en')
    {
        $this->source = source_host($user->application->getLeadSource());

        $this->lang = $lang;

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: trans('emails.become_wholesale_subject'),
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.members.approve_become_wholesale',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
