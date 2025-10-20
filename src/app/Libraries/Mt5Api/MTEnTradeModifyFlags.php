<?php

namespace App\Libraries\Mt5Api;

class MTEnTradeModifyFlags
{
    public const MODIFY_FLAGS_ADMIN = 1;

    public const MODIFY_FLAGS_MANAGER = 2;

    public const MODIFY_FLAGS_POSITION = 4;

    public const MODIFY_FLAGS_RESTORE = 8;

    public const MODIFY_FLAGS_API_ADMIN = 16;

    public const MODIFY_FLAGS_API_MANAGER = 32;

    public const MODIFY_FLAGS_API_SERVER = 64;

    public const MODIFY_FLAGS_API_GATEWAY = 128;

    public const MODIFY_FLAGS_API_SERVER_ADD = 256;

    //--- enumeration borders
    public const MODIFY_FLAGS_NONE = 0;

    public const MODIFY_FLAGS_ALL = 511;
}
