<?php

namespace App\Helpers\ThirdPartyApis\MicrosoftGraph\OutlookMail\Content;

class HTML extends Content
{
    public function __construct($content)
    {
        $this->content = $content;
        $this->contentType = 'HTML';
    }
}
