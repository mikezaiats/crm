<?php

namespace App\Libraries\Mt5Api;

class MTEnPositionAction
{
    public const POSITION_BUY = 0; // buy

    public const POSITION_SELL = 1; // sell

    //--- enumeration borders
    public const POSITION_FIRST = MTEnPositionAction::POSITION_BUY;

    public const POSITION_LAST = MTEnPositionAction::POSITION_SELL;
}
