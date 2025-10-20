<?php

namespace App\Libraries\Mt5Api;

class MTEnMarginFlags
{
    public const MARGIN_FLAGS_NONE = 0; // none

    public const MARGIN_FLAGS_CHECK_PROCESS = 1; // check margin after dealer confirmation

    public const MARGIN_FLAGS_CHECK_SLTP = 2; // check margin on SL-TP trigger

    public const MARGIN_FLAGS_HEDGE_LARGE_LEG = 4;  // check margin for hedged positions using large leg

    //--- enumeration borders
    public const MARGIN_FLAGS_FIRST = MTEnMarginFlags::MARGIN_FLAGS_NONE;

    public const MARGIN_FLAGS_LAST = MTEnMarginFlags::MARGIN_FLAGS_HEDGE_LARGE_LEG;
}
