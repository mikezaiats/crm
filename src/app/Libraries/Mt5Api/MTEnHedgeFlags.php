<?php

namespace App\Libraries\Mt5Api;

class MTEnHedgeFlags
{
    public const HEDGE_FLAGS_NONE = 0; // all disabled

    public const HEDGE_FLAGS_ALLOW_CLOSEBY = 1; // allow close by

    //--- flags borders
    public const HEDGE_FLAGS_FIRST = MTEnHedgeFlags::HEDGE_FLAGS_ALLOW_CLOSEBY;

    public const HEDGE_FLAGS_ALL = 1; // HEDGE_FLAGS_ALLOW_CLOSEBY
}
