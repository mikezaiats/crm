<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Throwable;

class NotifyJobFailed extends Mailable
{
    use Queueable;
    use SerializesModels;

    public string $exceptionMessage;

    public string $jobName;

    /**
     * Create a new message instance.
     */
    public function __construct(Throwable $exception, string $jobName = '')
    {
        $this->exceptionMessage = $exception->getMessage() ?: 'An unknown error occurred.';
        $this->jobName = $jobName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Job Failed: {$this->jobName}"
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notifications.job_failed'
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
