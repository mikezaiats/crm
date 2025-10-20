<?php

namespace App\Libraries\Mt5Api;

class MTTick
{
    //--- symbol
    public $Symbol;

    //---
    public $Digits;

    //--- bid price
    public $Bid;

    //--- ask price
    public $Ask;

    //--- last price
    public $Last;

    //--- volume
    public $Volume;

    //--- volume with extended accuracy
    public $VolumeReal;
}
