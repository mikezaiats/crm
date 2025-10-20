<?php

namespace App\Libraries\Mt5Api;

class MTEnTickFlags
{
    public const TICK_REALTIME = 1; // allow realtime tick apply

    public const TICK_COLLECTRAW = 2; // allow to collect raw ticks

    public const TICK_FEED_STATS = 4; // allow to receive price statisticks from datafeeds

    public const TICK_NEGATIVE_PRICES = 8; // allow to receive negative prices

    //--- flags borders
    public const TICK_NONE = 0;

    public const TICK_ALL = 15; // TICK_REALTIME | TICK_COLLECTRAW | TICK_FEED_STATS|TICK_NEGATIVE_PRICES
}
