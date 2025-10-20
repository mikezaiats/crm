<?php

namespace App\Libraries\Mt5Api;

class MTEnOrderState
{
    public const ORDER_STATE_STARTED = 0; // order started

    public const ORDER_STATE_PLACED = 1; // order placed in system

    public const ORDER_STATE_CANCELED = 2; // order canceled by client

    public const ORDER_STATE_PARTIAL = 3; // order partially filled

    public const ORDER_STATE_FILLED = 4; // order filled

    public const ORDER_STATE_REJECTED = 5; // order rejected

    public const ORDER_STATE_EXPIRED = 6; // order expired

    public const ORDER_STATE_REQUEST_ADD = 7;

    public const ORDER_STATE_REQUEST_MODIFY = 8;

    public const ORDER_STATE_REQUEST_CANCEL = 9;

    //--- enumeration borders
    public const ORDER_STATE_FIRST = MTEnOrderState::ORDER_STATE_STARTED;

    public const ORDER_STATE_LAST = MTEnOrderState::ORDER_STATE_REQUEST_CANCEL;
}
