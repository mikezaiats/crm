<?php

namespace App\Libraries\Mt5Api;

class MTEnSoActivation
{
    public const ACTIVATION_NONE = 0;

    public const ACTIVATION_MARGIN_CALL = 1;

    public const ACTIVATION_STOP_OUT = 2;

    //---
    public const ACTIVATION_FIRST = ACTIVATION_NONE;

    public const ACTIVATION_LAST = ACTIVATION_STOP_OUT;
}
