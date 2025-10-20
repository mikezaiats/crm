<?php

namespace App\Helpers\ThirdPartyApis\MicrosoftGraph\OutlookMail\Content;

class Text extends Content
{
    public function __construct($content)
    {
        $this->content = $content;
        $this->contentType = 'Text';
    }
}
