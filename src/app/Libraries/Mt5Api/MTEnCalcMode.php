<?php

namespace App\Libraries\Mt5Api;

class MTEnCalcMode
{
    //--- market maker modes
    public const TRADE_MODE_FOREX = 0;

    public const TRADE_MODE_FUTURES = 1;

    public const TRADE_MODE_CFD = 2;

    public const TRADE_MODE_CFDINDEX = 3;

    public const TRADE_MODE_CFDLEVERAGE = 4;

    public const TRADEMODE_FOREX_NO_LEVERAGE = 5;

    //--- market makers enumerations
    public const TRADE_MODE_MM_FIRST = MTEnCalcMode::TRADE_MODE_FOREX;

    public const TRADE_MODE_MM_LAST = MTEnCalcMode::TRADEMODE_FOREX_NO_LEVERAGE;

    //--- exchange modes
    public const TRADE_MODE_EXCH_STOCKS = 32;

    public const TRADE_MODE_EXCH_FUTURES = 33;

    public const TRADE_MODE_EXCH_FUTURES_FORTS = 34;

    public const TRADE_MODE_EXCH_OPTIONS = 35;

    public const TRADE_MODE_EXCH_OPTIONS_MARGIN = 36;

    public const TRADE_MODE_EXCH_BONDS = 37;

    public const TRADE_MODE_EXCH_STOCKS_MOEX = 38;

    public const TRADE_MODE_EXCH_BONDS_MOEX = 39;

    //--- exchange enumerations
    public const TRADE_MODE_EXCH_FIRST = MTEnCalcMode::TRADE_MODE_EXCH_STOCKS;

    public const TRADE_MODE_EXCH_LAST = MTEnCalcMode::TRADE_MODE_EXCH_BONDS_MOEX;

    //--- service modes
    public const TRADE_MODE_SERV_COLLATERAL = 64;

    //--- service enumerations
    public const TRADE_MODE_SERV_FIRST = MTEnCalcMode::TRADE_MODE_SERV_COLLATERAL;

    public const TRADE_MODE_SERV_LAST = MTEnCalcMode::TRADE_MODE_SERV_COLLATERAL;

    //--- enumeration borders
    public const TRADE_MODE_FIRST = MTEnCalcMode::TRADE_MODE_FOREX;

    public const TRADE_MODE_LAST = MTEnCalcMode::TRADE_MODE_SERV_COLLATERAL;
}
