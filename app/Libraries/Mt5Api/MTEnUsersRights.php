<?php

namespace App\Libraries\Mt5Api;

class MTEnUsersRights
{
    public const USER_RIGHT_NONE = 0x0000000000000000; // none

    public const USER_RIGHT_ENABLED = 0x0000000000000001; // client allowed to connect

    public const USER_RIGHT_PASSWORD = 0x0000000000000002; // client allowed to change password

    public const USER_RIGHT_TRADE_DISABLED = 0x0000000000000004; // client trading disabled

    public const USER_RIGHT_INVESTOR = 0x0000000000000008; // client is investor

    public const USER_RIGHT_CONFIRMED = 0x0000000000000010; // client certificate confirmed

    public const USER_RIGHT_TRAILING = 0x0000000000000020; // trailing stops are allowed

    public const USER_RIGHT_EXPERT = 0x0000000000000040; // expert advisors are allowed

    public const USER_RIGHT_OBSOLETE = 0x0000000000000080; // obsolete value

    public const USER_RIGHT_REPORTS = 0x0000000000000100; // trade reports are allowed

    public const USER_RIGHT_READONLY = 0x0000000000000200; // client is readonly

    public const USER_RIGHT_RESET_PASS = 0x0000000000000400; // client must change password at next login

    public const USER_RIGHT_OTP_ENABLED = 0x0000000000000800; // client allowed to use one-time password

    public const USER_RIGHT_CLIENT_CONFIRMED = 0x0000000000001000;

    public const USER_RIGHT_VIRTUAL_HOSTING = 0x0000000000002000; // client allowed to use sponsored by broker MetaTrader Virtual Hosting

    public const USER_RIGHT_API_ENABLED = 0x0000000000004000; // client API are allowed

    //--- enumeration borders
    public const USER_RIGHT_DEFAULT = 0x0000000000000163; // USER_RIGHT_ENABLED | USER_RIGHT_PASSWORD | USER_RIGHT_TRAILING | USER_RIGHT_EXPERT | USER_RIGHT_REPORTS

    public const USER_RIGHT_ALL = 0x0000000000004FFF;
}
