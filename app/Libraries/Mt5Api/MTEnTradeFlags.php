<?php

namespace App\Libraries\Mt5Api;

class MTEnTradeFlags
{
    public const TRADE_FLAGS_NONE = 0; // none

    public const TRADE_FLAGS_PROFIT_BY_MARKET = 1; // convert fx profit using market prices

    public const TRADE_FLAGS_ALLOW_SIGNALS = 2; // allow trade signals for symbol

    //--- flags borders
    public const TRADE_FLAGS_ALL = 3; // TRADE_FLAGS_PROFIT_BY_MARKET | TRADE_FLAGS_ALLOW_SIGNALS

    public const TRADE_FLAGS_DEFAULT = MTEnTradeFlags::TRADE_FLAGS_ALLOW_SIGNALS;
}
