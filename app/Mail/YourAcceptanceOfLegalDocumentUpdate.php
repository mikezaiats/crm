<?php

namespace App\Mail;

use App\Models\AccountFormVersion;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class YourAcceptanceOfLegalDocumentUpdate extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public User               $user,
        public AccountFormVersion $accountFormVersion,
        public array              $signedForms
    ) {
        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $formName = $this->accountFormVersion->accountForm->translationObject($this->locale)?->name;

        return new Envelope(
            subject: __('emails.your_acceptance_of_legal_document_update_subject', [
                'FORM_NAME' => $formName,
            ])
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.members.your_acceptance_of_legal_document_update',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        foreach ($this->signedForms as $name => $path) {
            $attachments[] = Attachment::fromPath($path)
                ->as("$name.pdf")
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
