<?php

namespace App\Libraries\Mt5Api;

class MTEnEntryFlags
{
    public const ENTRY_IN = 0;   // in market

    public const ENTRY_OUT = 1;   // out of market

    public const ENTRY_INOUT = 2;   // reverse

    public const ENTRY_OUT_BY = 3;   // closed by  hedged position

    public const ENTRY_STATE = 255; // state record

    //--- enumeration borders
    public const ENTRY_FIRST = MTEnEntryFlags::ENTRY_IN;

    public const ENTRY_LAST = MTEnEntryFlags::ENTRY_STATE;
}
