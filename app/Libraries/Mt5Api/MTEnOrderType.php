<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderType
{
    public const OP_BUY = 0; // buy order

    public const OP_SELL = 1; // sell order

    public const OP_BUY_LIMIT = 2; // buy limit order

    public const OP_SELL_LIMIT = 3; // sell limit order

    public const OP_BUY_STOP = 4; // buy stop order

    public const OP_SELL_STOP = 5; // sell stop order

    public const OP_BUY_STOP_LIMIT = 6; // buy stop limit order

    public const OP_SELL_STOP_LIMIT = 7; // sell stop limit order

    public const OP_CLOSE_BY = 8; // close by

    //--- enumeration borders
    public const OP_FIRST = MTEnOrderType::OP_BUY;

    public const OP_LAST = MTEnOrderType::OP_CLOSE_BY;
}
