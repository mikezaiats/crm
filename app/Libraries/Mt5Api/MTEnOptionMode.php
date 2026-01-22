<?php

namespace App\Libraries\Mt5Api;

class MTEnOptionMode
{
    public const OPTION_MODE_EUROPEAN_CALL = 0;

    public const OPTION_MODE_EUROPEAN_PUT = 1;

    public const OPTION_MODE_AMERICAN_CALL = 2;

    public const OPTION_MODE_AMERICAN_PUT = 3;

    //--- enumeration borders
    public const OPTION_MODE_FIRST = MTEnOptionMode::OPTION_MODE_EUROPEAN_CALL;

    public const OPTION_MODE_LAST = MTEnOptionMode::OPTION_MODE_AMERICAN_PUT;
}
