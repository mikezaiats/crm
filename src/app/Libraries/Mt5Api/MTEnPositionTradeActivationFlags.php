<?php

namespace App\Libraries\Mt5Api;

class MTEnPositionTradeActivationFlags
{
    public const ACTIV_FLAGS_NO_LIMIT = 0x01;

    public const ACTIV_FLAGS_NO_STOP = 0x02;

    public const ACTIV_FLAGS_NO_SLIMIT = 0x04;

    public const ACTIV_FLAGS_NO_SL = 0x08;

    public const ACTIV_FLAGS_NO_TP = 0x10;

    public const ACTIV_FLAGS_NO_SO = 0x20;

    public const ACTIV_FLAGS_NO_EXPIRATION = 0x40;

    //---
    public const ACTIV_FLAGS_NONE = 0x00;

    public const ACTIV_FLAGS_ALL = 0x7F;
}
