<?php

namespace App\Libraries\Mt5Api;

class MTEnSpliceType
{
    public const SPLICE_NONE = 0;

    public const SPLICE_UNADJUSTED = 1;

    public const SPLICE_ADJUSTED = 2;

    //--- enumeration borders
    public const SPLICE_FIRST = MTEnSpliceType::SPLICE_NONE;

    public const SPLICE_LAST = MTEnSpliceType::SPLICE_ADJUSTED;
}
