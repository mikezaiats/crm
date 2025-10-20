<?php

namespace App\Libraries\Mt5Api;

class MTEnTransferMode
{
    public const TRANSFER_MODE_DISABLED = 0;

    public const TRANSFER_MODE_NAME = 1;

    public const TRANSFER_MODE_GROUP = 2;

    public const TRANSFER_MODE_NAME_GROUP = 3;

    //--- enumeration borders
    public const TRANSFER_MODE_FIRST = MTEnTransferMode::TRANSFER_MODE_DISABLED;

    public const TRANSFER_MODE_LAST = MTEnTransferMode::TRANSFER_MODE_NAME_GROUP;
}
