<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentGatewayEnabledMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $lang = 'en';

    public $source;

    public function __construct(public string $gateway, public array $entities)
    {
        $this->subject = trans('emails.payment_gateway_enabled');

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.payment-gateway-enabled');
    }
}
