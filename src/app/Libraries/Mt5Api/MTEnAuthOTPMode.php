<?php

namespace App\Libraries\Mt5Api;

class MTEnAuthOTPMode
{
    public const AUTH_OTP_DISABLED = 0;

    public const AUTH_OTP_TOTP_SHA256 = 1;

    public const AUTH_OTP_TOTP_SHA256_WEB = 2;

    //--- enumeration borders
    public const AUTH_OTP_FIRST = MTEnAuthOTPMode::AUTH_OTP_DISABLED;

    public const AUTH_OTP_LAST = MTEnAuthOTPMode::AUTH_OTP_TOTP_SHA256_WEB;
}
