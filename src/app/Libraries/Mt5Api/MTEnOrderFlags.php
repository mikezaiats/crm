<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderFlags
{
    public const ORDER_FLAGS_NONE = 0; // none

    public const ORDER_FLAGS_MARKET = 1; // market orders

    public const ORDER_FLAGS_LIMIT = 2; // limit orders

    public const ORDER_FLAGS_STOP = 4; // stop orders

    public const ORDER_FLAGS_STOP_LIMIT = 8; // stop limit orders

    public const ORDER_FLAGS_SL = 16; // sl orders

    public const ORDER_FLAGS_TP = 32; // tp orders

    public const ORDER_FLAGS_CLOSEBY = 64; // close-by orders

    //--- all
    public const ORDER_FLAGS_FIRST = MTEnOrderFlags::ORDER_FLAGS_MARKET;

    public const ORDER_FLAGS_ALL = 127; // ORDER_FLAGS_MARKET|ORDER_FLAGS_LIMIT|ORDER_FLAGS_STOP|ORDER_FLAGS_STOP_LIMIT|ORDER_FLAGS_SL|ORDER_FLAGS_TP|ORDER_FLAGS_CLOSEBY
}
