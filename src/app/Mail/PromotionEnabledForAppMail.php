<?php

namespace App\Mail;

use App\Models\Application;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PromotionEnabledForAppMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public ?User $user;

    public string $lang = 'en';

    public $source;

    public $email_banner;

    public function __construct(
        public Application $application,
        public Promotion $promotion
    ) {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->user = $this->application->mainUser;

        $this->source = source_host($application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->lang = $this->user->language->abbreviation ?? 'en';

        $email_banner = null;
        if ($promotion->email_banner) {
            $email_banner = asset('storage/promotions/'. $promotion->email_banner);
        }

        $this->email_banner = $email_banner;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->promotion->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.notifications.promotion_enabled',
        );
    }
}
