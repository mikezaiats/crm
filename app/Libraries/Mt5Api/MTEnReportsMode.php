<?php

namespace App\Libraries\Mt5Api;

class MTEnReportsMode
{
    public const REPORTS_DISABLED = 0; // reports disabled

    public const REPORTS_STANDARD = 1; // standard mode

    //--- enumeration borders
    public const REPORTS_FIRST = MTEnReportsMode::REPORTS_DISABLED;

    public const REPORTS_LAST = MTEnReportsMode::REPORTS_STANDARD;
}
