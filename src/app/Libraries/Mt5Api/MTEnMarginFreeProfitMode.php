<?php

namespace App\Libraries\Mt5Api;

class MTEnMarginFreeProfitMode
{
    public const FREE_MARGIN_PROFIT_PL = 0; // both fixed loss and profit on free margin

    public const FREE_MARGIN_PROFIT_LOSS = 1; // only fixed loss on free margin

    //--- enumeration borders
    public const FREE_MARGIN_PROFIT_FIRST = MTEnMarginFreeProfitMode::FREE_MARGIN_PROFIT_PL;

    public const FREE_MARGIN_PROFIT_LAST = MTEnMarginFreeProfitMode::FREE_MARGIN_PROFIT_LOSS;
}
