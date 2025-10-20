<?php

namespace App\Models\MTSync\Demo;

use Illuminate\Database\Eloquent\Model;

class MT5Price extends Model
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt5_prices';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time' => 'datetime',
    ];
}
