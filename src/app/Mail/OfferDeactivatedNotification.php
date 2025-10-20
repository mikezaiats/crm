<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OfferDeactivatedNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $app_offer;

    public $offer_user;

    public $source;

    public $lang;

    public function __construct($app_offer)
    {
        $this->lang = $app_offer?->application?->mainUser?->language?->abbreviation ?? 'en';

        $this->subject = trans('emails.offer_deactivated', [], $this->lang);

        $this->source = source_host($app_offer->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->offer_user = $app_offer->application->mainUser->getUserHolderName();

        $this->app_offer = $app_offer;
    }

    public function build()
    {
        return $this->view('emails.admin.offer_deactivation');
    }
}
