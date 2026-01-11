<?php

namespace App\Libraries\Mt5Api;

class MTEnReportsFlags
{
    public const REPORTSFLAGS_NONE = 0; // none

    public const REPORTSFLAGS_EMAIL = 1; // send reports through email

    public const REPORTSFLAGS_SUPPORT = 2; // send reports copies on support email

    public const REPORTSFLAGS_STATEMENTS = 4; // generate reports

    //--- enumeration borders
    public const REPORTSFLAGS_ALL = 7;
}
