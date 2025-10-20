<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderTime
{
    public const ORDER_TIME_GTC = 0; // good till cancel

    public const ORDER_TIME_DAY = 1; // good till day

    public const ORDER_TIME_SPECIFIED = 2; // good till specified

    public const ORDER_TIME_SPECIFIED_DAY = 3; // good till specified day

    //--- enumeration borders
    public const ORDER_TIME_FIRST = MTEnOrderTime::ORDER_TIME_GTC;

    public const ORDER_TIME_LAST = MTEnOrderTime::ORDER_TIME_SPECIFIED_DAY;
}
