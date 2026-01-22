<?php

namespace App\Libraries\Mt5Api;

class MTEnREFlags
{
    public const RE_FLAGS_NONE = 0; // none

    public const RE_FLAGS_ORDER = 1; // confirm orders after price confirmation

    //--- enumeration borders
    public const RE_FLAGS_ALL = MTEnREFlags::RE_FLAGS_ORDER;
}
