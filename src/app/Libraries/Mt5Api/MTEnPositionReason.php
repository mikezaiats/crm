<?php

namespace App\Libraries\Mt5Api;

class MTEnPositionReason
{
    public const POSITION_REASON_CLIENT = 0;  // position placed manually

    public const POSITION_REASON_EXPERT = 1;  // position placed by expert

    public const POSITION_REASON_DEALER = 2;  // position placed by dealer

    public const POSITION_REASON_SL = 3;  // position placed due SL

    public const POSITION_REASON_TP = 4;  // position placed due TP

    public const POSITION_REASON_SO = 5;  // position placed due Stop-Out

    public const POSITION_REASON_ROLLOVER = 6;  // position placed due rollover

    public const POSITION_REASON_EXTERNAL_CLIENT = 7;  // position placed from the external system by client

    public const POSITION_REASON_VMARGIN = 8;  // position placed due variation margin

    public const POSITION_REASON_GATEWAY = 9;  // position placed by gateway

    public const POSITION_REASON_SIGNAL = 10; // position placed by signal service

    public const POSITION_REASON_SETTLEMENT = 11; // position placed due settlement

    public const POSITION_REASON_TRANSFER = 12; // position placed due position transfer

    public const POSITION_REASON_SYNC = 13; // position placed due position synchronization

    public const POSITION_REASON_EXTERNAL_SERVICE = 14; // position placed from the external system due service issues

    public const POSITION_REASON_MIGRATION = 15; // position placed due migration

    public const POSITION_REASON_MOBILE = 16; // position placed by mobile terminal

    public const POSITION_REASON_WEB = 17; // position placed by web terminal

    public const POSITION_REASON_SPLIT = 18; // position placed due split

    //--- enumeration borders
    public const POSITION_REASON_FIRST = MTEnPositionReason::POSITION_REASON_CLIENT;

    public const POSITION_REASON_LAST = MTEnPositionReason::POSITION_REASON_SPLIT;
}
