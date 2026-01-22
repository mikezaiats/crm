<?php

namespace App\Mail;

use App\Models\ExpoCampaignLead;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExpoBookingConfirmation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $startTime;

    public $endTime;

    public $date;

    public $leadName;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(ExpoCampaignLead $lead)
    {
        $this->subject = __('emails.your_booking_is_confirmed');

        $this->lang = 'en';

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];

        $slot = $lead->expoCampaignSlot;
        $this->startTime = $slot?->start_time?->format('g:i A');
        $this->endTime = $slot?->end_time?->format('g:i A');
        $this->date = $slot?->date?->format('F j, Y');
        $this->leadName = $lead->name ?? 'there';
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.members.expo_booking_confirmation');
    }

    public function attachments(): array
    {
        return [
            Attachment::fromPath('https://cdn.ingot.link/FED_Floor_Plan_2025_2_1_8a239cab22.pdf')
                ->as('Booth_Map.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
