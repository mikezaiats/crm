<?php

namespace App\Libraries\Mt5Api;

class MTEnFillingFlags
{
    public const FILL_FLAGS_NONE = 0; // none

    public const FILL_FLAGS_FOK = 1; // allowed FOK

    public const FILL_FLAGS_IOC = 2; // allowed IOC

    //--- flags borders
    public const FILL_FLAGS_FIRST = MTEnFillingFlags::FILL_FLAGS_FOK;

    public const FILL_FLAGS_ALL = 3; //MTEnFillingFlags::FILL_FLAGS_FOK | MTEnFillingFlags::FILL_FLAGS_IOC;
}
