<?php

namespace App\Libraries\Mt5Api;

class MTEnSwapMode
{
    public const SWAP_DISABLED = 0;

    public const SWAP_BY_POINTS = 1;

    public const SWAP_BY_SYMBOL_CURRENCY = 2;

    public const SWAP_BY_MARGIN_CURRENCY = 3;

    public const SWAP_BY_GROUP_CURRENCY = 4;

    public const SWAP_BY_INTEREST_CURRENT = 5;

    public const SWAP_BY_INTEREST_OPEN = 6;

    public const SWAP_REOPEN_BY_CLOSE_PRICE = 7;

    public const SWAP_REOPEN_BY_BID = 8;

    public const SWAP_BY_PROFIT_CURRENCY = 9;

    //--- enumeration borders
    public const SWAP_FIRST = MTEnSwapMode::SWAP_DISABLED;

    public const SWAP_LAST = MTEnSwapMode::SWAP_BY_PROFIT_CURRENCY;
}
