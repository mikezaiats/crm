<?php

namespace App\Libraries\Mt5Api;

class MTEnCommissionVolumeType
{
    public const COMM_TYPE_DEAL = 0; // commission per deal

    public const COMM_TYPE_VOLUME = 1; // commission per volume

    //--- enumeration borders
    public const COMM_TYPE_FIRST = MTEnCommissionVolumeType::COMM_TYPE_DEAL;

    public const COMM_TYPE_LAST = MTEnCommissionVolumeType::COMM_TYPE_VOLUME;
}
