<?php

namespace App\Libraries\Mt5Api;

class MTPositionEnTradeModifyFlags
{
    public const MODIFY_FLAGS_ADMIN = 0x01;

    public const MODIFY_FLAGS_MANAGER = 0x02;

    public const MODIFY_FLAGS_POSITION = 0x04;

    public const MODIFY_FLAGS_RESTORE = 0x08;

    public const MODIFY_FLAGS_API_ADMIN = 0x10;

    public const MODIFY_FLAGS_API_MANAGER = 0x20;

    public const MODIFY_FLAGS_API_SERVER = 0x40;

    public const MODIFY_FLAGS_API_GATEWAY = 0x80;

    //--- enumeration borders
    public const MODIFY_FLAGS_NONE = 0x00;

    public const MODIFY_FLAGS_ALL = 0xFF;
}
