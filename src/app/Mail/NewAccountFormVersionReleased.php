<?php

namespace App\Mail;

use App\Models\AccountFormVersion;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewAccountFormVersionReleased extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    public string $loginUrl;

    public string $lang;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public AccountFormVersion $accountFormVersion,
        public User               $user
    ) {
        $locale = $this->user->language->abbreviation ?? ($this->locale ?? 'en');
        $this->lang = $locale;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->loginUrl = "{$this->source}/{$locale}/login";
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $formName = $this->accountFormVersion->accountForm->translationObject($this->locale)?->name;

        return new Envelope(
            subject: __('content.action_required_new_form_version', [
                'form_name' => $formName,
            ])
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.members.new_account_form_version_released',
        );
    }
}
