<?php

namespace App\Libraries\Mt5Api;

class MTEnHistoryLimit
{
    public const TRADE_HISTORY_ALL = 0; // unlimited

    public const TRADE_HISTORY_MONTHS_1 = 1; // one month

    public const TRADE_HISTORY_MONTHS_3 = 2; // 3 months

    public const TRADE_HISTORY_MONTHS_6 = 3; // 6 months

    public const TRADE_HISTORY_YEAR_1 = 4; // 1 year

    public const TRADE_HISTORY_YEAR_2 = 5; // 2 years

    public const TRADE_HISTORY_YEAR_3 = 6; // 3 years

    //--- enumeration borders
    public const TRADE_HISTORY_FIRST = MTEnHistoryLimit::TRADE_HISTORY_ALL;

    public const TRADE_HISTORY_LAST = MTEnHistoryLimit::TRADE_HISTORY_YEAR_3;
}
