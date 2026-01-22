<?php

namespace App\Libraries\Mt5Api;

class MTEnGroupSymbolPermissions
{
    public const PERMISSION_NONE = 0;

    public const PERMISSION_BOOK = 1;

    //--- enumeration borders
    public const PERMISSION_DEFAULT = MTEnGroupSymbolPermissions::PERMISSION_BOOK;

    public const PERMISSION_ALL = MTEnGroupSymbolPermissions::PERMISSION_BOOK;
}
