<?php

namespace App\Models\MTSync\Demo;

use App\Models\BaseModel;

class MT5Price extends BaseModel
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt5_prices';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time' => 'datetime',
    ];
}
