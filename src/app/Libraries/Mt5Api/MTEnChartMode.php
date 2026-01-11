<?php

namespace App\Libraries\Mt5Api;

class MTEnChartMode
{
    public const CHART_MODE_BID_PRICE = 0;

    public const CHART_MODE_LAST_PRICE = 1;

    public const CHART_MODE_OLD = 255;

    //--- enumeration borders
    public const CHART_MODE_FIRST = MTEnChartMode::CHART_MODE_BID_PRICE;

    public const CHART_MODE_LAST = MTEnChartMode::CHART_MODE_OLD;
}
