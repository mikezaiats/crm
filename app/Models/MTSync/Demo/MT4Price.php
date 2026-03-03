<?php

namespace App\Models\MTSync\Demo;

use App\Models\BaseModel;

class MT4Price extends BaseModel
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt4_prices';

    protected $guarded = ['id'];

    protected $perPage = 50;
}
