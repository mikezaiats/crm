<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class PaymentGatewayDisabledMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $lang = 'en';

    public $source;

    public function __construct(public string $gateway, public array $entities)
    {
        $this->subject = trans('emails.payment_gateway_disabled');

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.payment-gateway-disabled');
    }
}
