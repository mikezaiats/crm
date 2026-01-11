<?php

namespace App\Libraries\Mt5Api;

class MTEnActivation
{
    public const ACTIVATION_NONE = 0; // none

    public const ACTIVATION_SL = 1; // SL activated

    public const ACTIVATION_TP = 2; // TP activated

    public const ACTIVATION_STOPOUT = 3; // Stop-Out activated

    //--- enumeration borders
    public const ACTIVATION_FIRST = MTEnActivation::ACTIVATION_NONE;

    public const ACTIVATION_LAST = MTEnActivation::ACTIVATION_STOPOUT;
}
