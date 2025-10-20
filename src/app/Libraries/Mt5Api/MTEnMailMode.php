<?php

namespace App\Libraries\Mt5Api;

class MTEnMailMode
{
    public const MAIL_MODE_DISABLED = 0; // disable internal email

    public const MAIL_MODE_FULL = 1; // enable internal email

    //--- enumeration borders
    public const MAIL_MODE_FIRST = MTEnMailMode::MAIL_MODE_DISABLED;

    public const MAIL_MODE_LAST = MTEnMailMode::MAIL_MODE_FULL;
}
