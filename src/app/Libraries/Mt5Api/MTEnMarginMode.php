<?php

namespace App\Libraries\Mt5Api;

class MTEnMarginMode
{
    public const MARGIN_MODE_RETAIL = 0;  // Retail FX, Retail CFD, Retail Futures

    public const MARGIN_MODE_EXCHANGE_DISCOUNT = 1;  // Exchange, margin discount rates based

    public const MARGIN_MODE_RETAIL_HEDGED = 2;  // Retail FX, Retail CFD, Retail Futures with hedged positions

    //--- enumeration borders
    public const MARGIN_MODE_FIRST = MTEnMarginMode::MARGIN_MODE_RETAIL;

    public const MARGIN_MODE_LAST = MTEnMarginMode::MARGIN_MODE_RETAIL_HEDGED;
}
