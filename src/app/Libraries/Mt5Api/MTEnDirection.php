<?php

namespace App\Libraries\Mt5Api;

class MTEnDirection
{
    public const DIR_NONE = 0; // direction unknown

    public const DIR_UP = 1; // price up

    public const DIR_DOWN = 2; // price down

    //--- enumeration borders
    public const DIR_FIRST = MTEnDirection::DIR_NONE;

    public const DIR_LAST = MTEnDirection::DIR_DOWN;
}
