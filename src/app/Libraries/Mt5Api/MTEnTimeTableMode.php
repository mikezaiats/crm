<?php

namespace App\Libraries\Mt5Api;

class MTEnTimeTableMode
{
    public const TIME_MODE_DISABLED = 0; // work enabled

    public const TIME_MODE_ENABLED = 1; // work disabled

    //---
    public const TIME_MODE_FIRST = MTEnTimeTableMode::TIME_MODE_DISABLED;

    public const TIME_MODE_LAST = MTEnTimeTableMode::TIME_MODE_ENABLED;
}
