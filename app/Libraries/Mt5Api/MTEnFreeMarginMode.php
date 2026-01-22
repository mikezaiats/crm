<?php

namespace App\Libraries\Mt5Api;

class MTEnFreeMarginMode
{
    public const FREE_MARGIN_NOT_USE_PL = 0; // don't use floating profit and loss

    public const FREE_MARGIN_USE_PL = 1; // use floating profit and loss

    public const FREE_MARGIN_PROFIT = 2; // use floating profit only

    public const FREE_MARGIN_LOSS = 3; // use floating loss only

    //--- enumeration borders
    public const FREE_MARGIN_FIRST = MTEnFreeMarginMode::FREE_MARGIN_NOT_USE_PL;

    public const FREE_MARGIN_LAST = MTEnFreeMarginMode::FREE_MARGIN_LOSS;
}
