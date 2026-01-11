<?php

namespace App\Mail;

use App\Helpers\DynamicMailHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\AffiliateWebsite;
use Illuminate\Queue\SerializesModels;

class DynamicMailable extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $templateKey;

    public $replacements;

    public $source;

    public $track_token;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($templateKey, $replacements, $source = null, $track_token = null)
    {
        $this->templateKey = $templateKey;
        $this->replacements = $replacements;
        $this->source = $source ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();
        $this->track_token = $track_token;
        [$dynamicEmail, $subject] = DynamicMailHelper::getDynamicEmail($this->templateKey, $this->source, $this->replacements, $this->track_token);
        $this->subject = $subject;
        $this->html($dynamicEmail);

        $this->metadata = [
            'source' => $this->source,
        ];
    }
}
