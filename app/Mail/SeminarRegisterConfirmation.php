<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SeminarRegisterConfirmation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $campaign_name;

    public $user_name;

    public $date;

    public $time;

    public $lang;

    public $seminar;

    public $source;

    /**
     * Create a new message instance.
     *
     * @param object $seminar
     */
    public function __construct(protected object $seminarObj, $lang = 'en')
    {
        $this->date = Carbon::create($seminarObj->start_time)->format('d/m/Y');
        $this->time = Carbon::create($seminarObj->start_time)->format('H:i');

        $this->seminar = $seminarObj->translationObject($seminarObj->language->abbreviation);
        $this->lang = $seminarObj->language_abbreviation ?? $lang;
        $this->subject = trans('emails.seminar_success_register', [], $lang);

        $source = $seminarObj->affiliate_website?->name;

        $this->source = source_host($source);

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
            subject: trans('emails.seminar_register_notification', [], $this->lang),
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
            view: 'emails.notifications.seminar_register_confirmation',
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
