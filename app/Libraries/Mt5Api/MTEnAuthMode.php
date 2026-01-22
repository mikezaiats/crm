<?php

namespace App\Libraries\Mt5Api;

class MTEnAuthMode
{
    public const AUTH_STANDARD = 0; // standard authorization

    public const AUTH_RSA1024 = 1; // RSA1024 certificate

    public const AUTH_RSA2048 = 2; // RSA2048 certificate

    public const AUTH_RSA_CUSTOM = 3; // RSA custom

    //--- enumeration borders
    public const AUTH_FIRST = MTEnAuthMode::AUTH_STANDARD;

    public const AUTH_LAST = MTEnAuthMode::AUTH_RSA_CUSTOM;
}
