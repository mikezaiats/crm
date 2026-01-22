<?php

namespace App\Libraries\Mt5Api;

class MTEnGTCMode
{
    public const ORDERS_GTC = 0;

    public const ORDERS_DAILY = 1;

    public const ORDERS_DAILY_NO_STOPS = 2;

    //--- enumeration borders
    public const ORDERS_FIRST = MTEnGTCMode::ORDERS_GTC;

    public const ORDERS_LAST = MTEnGTCMode::ORDERS_DAILY_NO_STOPS;
}
