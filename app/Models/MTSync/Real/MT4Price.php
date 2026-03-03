<?php

namespace App\Models\MTSync\Real;

use App\Models\BaseModel;

class MT4Price extends BaseModel
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt4_prices';

    protected $guarded = ['id'];

    protected $perPage = 50;
}
