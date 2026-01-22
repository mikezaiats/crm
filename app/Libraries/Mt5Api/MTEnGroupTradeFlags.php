<?php

namespace App\Libraries\Mt5Api;

class MTEnGroupTradeFlags
{
    public const TRADEFLAGS_NONE = 0;   // none

    public const TRADEFLAGS_SWAPS = 1;   // allow swaps charges

    public const TRADEFLAGS_TRAILING = 2;   // allow trailing stops

    public const TRADEFLAGS_EXPERTS = 4;   // allow expert advisors

    public const TRADEFLAGS_EXPIRATION = 8;   // allow orders expiration

    public const TRADEFLAGS_SIGNALS_ALL = 16;  // allow trade signals

    public const TRADEFLAGS_SIGNALS_OWN = 32;  // allow trade signals only from own server

    public const TRADEFLAGS_SO_COMPENSATION = 64;  // allow negative balance compensation after stop out

    //--- enumeration borders
    public const TRADEFLAGS_DEFAULT = 31;

    public const TRADEFLAGS_ALL = 127;
}
