<?php

namespace App\Libraries\Mt5Api;

class MTEnNewsMode
{
    public const NEWS_MODE_DISABLED = 0; // disable news

    public const NEWS_MODE_HEADERS = 1; // enable only news headers

    public const NEWS_MODE_FULL = 2; // enable full news

    //--- enumeration borders
    public const NEWS_MODE_FIRST = MTEnNewsMode::NEWS_MODE_DISABLED;

    public const NEWS_MODE_LAST = MTEnNewsMode::NEWS_MODE_FULL;
}
