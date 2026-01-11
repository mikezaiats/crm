<?php

namespace App\Libraries\Mt5Api;

class MTEnGroupMarginFlags
{
    public const MARGIN_FLAGS_NONE = 0; // none

    public const MARGIN_FLAGS_CLEAR_ACC = 1; // clear accumulated profit at end of day

    //--- enumeration borders
    public const MARGIN_FLAGS_ALL = MTEnGroupMarginFlags::MARGIN_FLAGS_CLEAR_ACC;
}
