<?php

namespace App\Libraries\Mt5Api;

class MTEnUpdateMode
{
    public const UPDATE_DISABLE = 0; // disable LiveUpdate

    public const UPDATE_ENABLE = 1; // enable LiveUpdate

    public const UPDATE_ENABLE_BETA = 2; // enable LiveUpdate, including beta releases

    //--- enumeration borders
    public const UPDATE_FIRST = MTEnUpdateMode::UPDATE_DISABLE;

    public const UPDATE_LAST = MTEnUpdateMode::UPDATE_ENABLE_BETA;
}
