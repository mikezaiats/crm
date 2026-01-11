<?php

namespace App\Libraries\Mt5Api;

class MTEnStopOutMode
{
    public const STOPOUT_PERCENT = 0; // stop-out in percent

    public const STOPOUT_MONEY = 1; // stop-out in money

    //--- enumeration borders
    public const STOPOUT_FIRST = MTEnStopOutMode::STOPOUT_PERCENT;

    public const STOPOUT_LAST = MTEnStopOutMode::STOPOUT_MONEY;
}
