<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OfferActionNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $offer_user;

    public $app_offer;

    public $app_id;

    public $reason;

    public $decision;

    public $account_manager_name;

    public $source;

    public $lang;

    public function __construct($app_offer, $user_account_manager, $decision)
    {
        $this->offer_user = $app_offer->application->mainUser->getUserHolderName();
        $this->reason = $app_offer['comment'];
        $this->app_offer = $app_offer;
        $this->app_id = $app_offer['application_id'];
        $this->decision = $decision;
        $this->account_manager_name = $user_account_manager->getUserHolderName();

        $this->lang = $app_offer->application->user->language->abbreviation ?? 'en';

        $this->source = source_host($app_offer->application->getLeadSource());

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
            subject: 'IB Offer Pending Order Update',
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
            view: 'emails.admin.offer_action',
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
