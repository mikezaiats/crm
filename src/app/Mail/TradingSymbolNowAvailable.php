<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TradingSymbolNowAvailable extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $metadata;

    public $order;

    public $comment;

    /**
     * Create a new message instance.
     */
    public function __construct($order, $locale = 'en', $comment = null)
    {
        $this->lang = $locale;

        $this->order = $order;

        $this->comment = $comment;

        $this->subject = trans('emails.trading_symbol_now_available', [], $this->lang);

        $this->source = source_host($order->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.trading_symbol_now_available');
    }
}
