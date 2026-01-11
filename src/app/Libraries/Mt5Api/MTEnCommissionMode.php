<?php

namespace App\Libraries\Mt5Api;

class MTEnCommissionMode
{
    public const COMM_MONEY_DEPOSIT = 0; // in money, in group deposit currency

    public const COMM_MONEY_SYMBOL_BASE = 1; // in money, in symbol base currency

    public const COMM_MONEY_SYMBOL_PROFIT = 2; // in money, in symbol profit currency

    public const COMM_MONEY_SYMBOL_MARGIN = 3; // in money, in symbol margin currency

    public const COMM_PIPS = 4; // in pips

    public const COMM_PERCENT = 5; // in percent

    //--- enumeration borders
    public const COMM_FIRST = MTEnCommissionMode::COMM_MONEY_DEPOSIT;

    public const COMM_LAST = MTEnCommissionMode::COMM_PERCENT;
}
