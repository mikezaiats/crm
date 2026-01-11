<?php

namespace App\Libraries\Mt5Api;

class MTEnPermissionsFlags
{
    public const PERMISSION_NONE = 0; // default

    public const PERMISSION_CERT_CONFIRM = 1; // certificate confirmation neccessary

    public const PERMISSION_ENABLE_CONNECTION = 2; // clients connections allowed

    public const PERMISSION_RESET_PASSWORD = 4; // reset password after first logon

    public const PERMISSION_FORCED_OTP_USAGE = 8;  // forced usage OTP

    public const PERMISSION_RISK_WARNING = 16; // show risk warning window on start

    public const PERMISSION_REGULATION_PROTECT = 32; // country-specific regulatory protection

    //--- enumeration borders
    public const PERMISSION_ALL = 63;
}
