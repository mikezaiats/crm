<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UniversityLeadConfirmationMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public $source,
        public $lang = 'en',
        public $has_terms = false,
        public $has_promo_code = false,
    ) {
        $this->subject = __('emails.welcome_s', [], $this->lang);
        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.university-lead-confirmation');
    }
}
