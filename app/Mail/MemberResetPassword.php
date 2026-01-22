<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MemberResetPassword extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $link;

    public $user;

    public $source;

    public $lang;

    public $token;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    /**
     * Create a new message instance.
     */
    public function __construct($user, $token)
    {
        $this->user = $user;

        $this->token = $token;

        $this->lang = $user->language?->abbreviation ?? 'en';

        $this->source = source_host($user->application?->getLeadSource());

        $this->link = $this->source . route('password.reset', [
            'token' => $this->token,
            'email' => $this->user->email
        ], false);

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: trans('emails.reset_your_password', [], $this->lang),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.register.reset_password',
            with: [
                'link' => $this->link,
                'user_name' => $this->user->first_name ?? '',
                'source' => $this->source,
                'lang' => $this->lang,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
