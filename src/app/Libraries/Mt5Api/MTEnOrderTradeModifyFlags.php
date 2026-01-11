<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderTradeModifyFlags
{
    public const MODIFY_FLAGS_ADMIN = 0x001;

    public const MODIFY_FLAGS_MANAGER = 0x002;

    public const MODIFY_FLAGS_POSITION = 0x004;

    public const MODIFY_FLAGS_RESTORE = 0x008;

    public const MODIFY_FLAGS_API_ADMIN = 0x010;

    public const MODIFY_FLAGS_API_MANAGER = 0x020;

    public const MODIFY_FLAGS_API_SERVER = 0x040;

    public const MODIFY_FLAGS_API_GATEWAY = 0x080;

    public const MODIFY_FLAGS_API_SERVER_ADD = 0x100;

    //--- enumeration borders
    public const MODIFY_FLAGS_NONE = 0x000;

    public const MODIFY_FLAGS_ALL = 0x1FF;
}
