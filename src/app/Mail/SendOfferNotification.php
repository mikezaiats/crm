<?php

namespace App\Mail;

use Barryvdh\DomPDF\Facade\Pdf as attachPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendOfferNotification extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $offer;

    public $data;

    public $source;

    public $lang;

    public function __construct($offer, $data, $source, $lang = 'en')
    {
        $this->offer = $offer;

        $this->subject = trans('emails.offer_sent', [], $lang);

        $this->lang = $lang;

        $this->data = $data;

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        $view = 'exports.pdf.app_offer';

        $pdf = attachPdf::loadView($view, ['data' => $this->data]);

        return $this->attachData($pdf->output(), 'offer.pdf')->view('emails.members.offer_sent');
    }
}
