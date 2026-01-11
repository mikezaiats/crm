<?php

namespace App\Libraries\Mt5Api;

class MTEnRequestFlags
{
    public const REQUEST_FLAGS_NONE = 0; // node

    public const REQUEST_FLAGS_ORDER = 1; // trade orders should be additional confirmed after quotation

    //--- flags borders
    public const REQUEST_FLAGS_ALL = MTEnRequestFlags::REQUEST_FLAGS_ORDER;
}
