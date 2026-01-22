<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderFilling
{
    public const ORDER_FILL_FOK = 0; // fill or kill

    public const ORDER_FILL_IOC = 1; // immediate or cancel

    public const ORDER_FILL_RETURN = 2; // return order in queue

    //--- enumeration borders
    public const ORDER_FILL_FIRST = MTEnOrderFilling::ORDER_FILL_FOK;

    public const ORDER_FILL_LAST = MTEnOrderFilling::ORDER_FILL_RETURN;
}
