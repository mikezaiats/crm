<?php

namespace App\Libraries\Mt5Api;

class EnSectors
{
    public const SECTOR_UNDEFINED = 0;

    public const SECTOR_BASIC_MATERIALS = 1;

    public const SECTOR_COMMUNICATION_SERVICES = 2;

    public const SECTOR_CONSUMER_CYCLICAL = 3;

    public const SECTOR_CONSUMER_DEFENSIVE = 4;

    public const SECTOR_ENERGY = 5;

    public const SECTOR_FINANCIAL = 6;

    public const SECTOR_HEALTHCARE = 7;

    public const SECTOR_INDUSTRIALS = 8;

    public const SECTOR_REAL_ESTATE = 9;

    public const SECTOR_TECHNOLOGY = 10;

    public const SECTOR_UTILITIES = 11;

    public const SECTOR_CURRENCY = 12;

    public const SECTOR_CURRENCY_CRYPTO = 13;

    public const SECTOR_INDEXES = 14;

    public const SECTOR_COMMODITIES = 15;

    //--- enumeration borders
    public const SECTOR_FIRST = EnSectors::SECTOR_UNDEFINED;

    public const SECTOR_LAST = EnSectors::SECTOR_COMMODITIES;
}
