<?php

namespace App\Libraries\Mt5Api;

class MTEnExpirationFlags
{
    public const TIME_FLAGS_NONE = 0; // none

    public const TIME_FLAGS_GTC = 1; // allowed Good Till Cancel

    public const TIME_FLAGS_DAY = 2; // allowed Good Till Day

    public const TIME_FLAGS_SPECIFIED = 4; // allowed specified expiration date

    public const TIME_FLAGS_SPECIFIED_DAY = 8; // allowed specified expiration date as day

    //--- flags borders
    public const TIME_FLAGS_FIRST = MTEnExpirationFlags::TIME_FLAGS_GTC;

    public const TIME_FLAGS_ALL = 15; // TIME_FLAGS_GTC|TIME_FLAGS_DAY|TIME_FLAGS_SPECIFIED|TIME_FLAGS_SPECIFIED_DAY
}
