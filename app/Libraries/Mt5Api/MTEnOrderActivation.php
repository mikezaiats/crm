<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderActivation
{
    public const ACTIVATION_NONE = 0; // none

    public const ACTIVATION_PENDING = 1; // pending order activated

    public const ACTIVATION_STOPLIMIT = 2; // stop-limit order activated

    public const ACTIVATION_EXPIRATION = 3;

    public const ACTIVATION_STOPOUT = 4;  // order activate for stop-out

    //--- enumeration borders
    public const ACTIVATION_FIRST = MTEnOrderActivation::ACTIVATION_NONE;

    public const ACTIVATION_LAST = MTEnOrderActivation::ACTIVATION_STOPOUT;
}
