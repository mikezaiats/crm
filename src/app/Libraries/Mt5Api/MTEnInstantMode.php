<?php

namespace App\Libraries\Mt5Api;

class MTEnInstantMode
{
    public const INSTANT_CHECK_NORMAL = 0;

    //--- begin and end of check
    public const INSTANT_CHECK_FIRST = MTEnInstantMode::INSTANT_CHECK_NORMAL;

    public const INSTANT_CHECK_LAST = MTEnInstantMode::INSTANT_CHECK_NORMAL;
}
