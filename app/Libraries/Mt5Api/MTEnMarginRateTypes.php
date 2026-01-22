<?php

namespace App\Libraries\Mt5Api;

class MTEnMarginRateTypes
{
    public const MARGIN_RATE_BUY = 0;

    public const MARGIN_RATE_SELL = 1;

    public const MARGIN_RATE_BUY_LIMIT = 2;

    public const MARGIN_RATE_SELL_LIMIT = 3;

    public const MARGIN_RATE_BUY_STOP = 4;

    public const MARGIN_RATE_SELL_STOP = 5;

    public const MARGIN_RATE_BUY_STOP_LIMIT = 6;

    public const MARGIN_RATE_SELL_STOP_LIMIT = 7;

    //--- enumeration borders
    public const MARGIN_RATE_FIRST = MTEnMarginRateTypes::MARGIN_RATE_BUY;

    public const MARGIN_RATE_LAST = MTEnMarginRateTypes::MARGIN_RATE_SELL_STOP_LIMIT;
}
