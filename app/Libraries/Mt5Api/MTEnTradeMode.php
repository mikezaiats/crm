<?php

namespace App\Libraries\Mt5Api;

class MTEnTradeMode
{
    public const TRADE_DISABLED = 0; // trade disabled

    public const TRADE_LONGONLY = 1; // only long positions allowed

    public const TRADE_SHORTONLY = 2; // only short positions allowed

    public const TRADE_CLOSEONLY = 3; // only positions closure

    public const TRADE_FULL = 4; // all trade operations are allowed

    //--- enumeration borders
    public const TRADE_FIRST = MTEnTradeMode::TRADE_DISABLED;

    public const TRADE_LAST = MTEnTradeMode::TRADE_FULL;

    /**
     * Get object
     *
     * @param $id
     *
     * @return MTEnTradeMode
     */
    public static function Get($id)
    {
        $id = (int) $id;
        switch ($id) {
            case MTEnTradeMode::TRADE_DISABLED:
                return MTEnTradeMode::TRADE_DISABLED;
                //---
            case MTEnTradeMode::TRADE_LONGONLY:
                return MTEnTradeMode::TRADE_LONGONLY;
                //---
            case MTEnTradeMode::TRADE_SHORTONLY:
                return MTEnTradeMode::TRADE_SHORTONLY;
                //---
            case MTEnTradeMode::TRADE_CLOSEONLY:
                return MTEnTradeMode::TRADE_CLOSEONLY;
                //---
            case MTEnTradeMode::TRADE_FULL:
                return MTEnTradeMode::TRADE_FULL;
                //---
            case MTEnTradeMode::TRADE_FIRST:
                return MTEnTradeMode::TRADE_FIRST;
                //---
            case MTEnTradeMode::TRADE_LAST:
                return MTEnTradeMode::TRADE_LAST;
        }
    }
}
