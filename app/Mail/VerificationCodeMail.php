<?php

namespace App\Mail;

use App\Models\AffiliateWebsite;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $code;

    public $userName;

    public $lang;

    public $source;

    public function __construct(
        $code,
        $userName = null,
        $lang = 'en',
        $entityId = null,
    ) {
        $this->code = $code;

        $this->userName = $userName;

        $this->lang = $lang;

        $this->subject = trans('emails.your_verification_code', [], $this->lang);

        $host = null;
        if (!blank($entityId)) {
            $host = AffiliateWebsite::query()
                ->where('regulation_entity_id', $entityId)
                ->value('name') ?? null;
        }

        $this->source = source_host($host);

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.verification_code');
    }
}
