<?php

namespace App\Libraries\Mt5Api;

class MTEnExecutionMode
{
    public const EXECUTION_REQUEST = 0; // Request Execution

    public const EXECUTION_INSTANT = 1; // Instant Execution

    public const EXECUTION_MARKET = 2; // Market Execution

    public const EXECUTION_EXCHANGE = 3; // Exchange Execution

    //--- enumeration borders
    public const EXECUTION_FIRST = MTEnExecutionMode::EXECUTION_REQUEST;

    public const EXECUTION_LAST = MTEnExecutionMode::EXECUTION_EXCHANGE;
}
