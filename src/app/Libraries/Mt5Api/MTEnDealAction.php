<?php

namespace App\Libraries\Mt5Api;

class MTEnDealAction
{
    public const DEAL_BUY = 0; // buy

    public const DEAL_SELL = 1; // sell

    public const DEAL_BALANCE = 2; // deposit operation

    public const DEAL_CREDIT = 3; // credit operation

    public const DEAL_CHARGE = 4; // additional charges

    public const DEAL_CORRECTION = 5; // correction deals

    public const DEAL_BONUS = 6; // bouns

    public const DEAL_COMMISSION = 7; // commission

    public const DEAL_COMMISSION_DAILY = 8; // daily commission

    public const DEAL_COMMISSION_MONTHLY = 9; // monthly commission

    public const DEAL_AGENT_DAILY = 10; // daily agent commission

    public const DEAL_AGENT_MONTHLY = 11; // monthly agent commission

    public const DEAL_INTERESTRATE = 12; // interest rate charges

    public const DEAL_BUY_CANCELED = 13; // canceled buy deal

    public const DEAL_SELL_CANCELED = 14; // canceled sell deal

    public const DEAL_DIVIDEND = 15; // dividend

    public const DEAL_DIVIDEND_FRANKED = 16; // franked dividend

    public const DEAL_TAX = 17; // taxes

    public const DEAL_AGENT = 18; // instant agent commission

    public const DEAL_SO_COMPENSATION = 19; // negative balance compensation after stop-out

    //--- enumeration borders
    public const DEAL_FIRST = MTEnDealAction::DEAL_BUY;

    public const DEAL_LAST = MTEnDealAction::DEAL_SO_COMPENSATION;
}
