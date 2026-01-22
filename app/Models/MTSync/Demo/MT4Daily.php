<?php

namespace App\Models\MTSync\Demo;

use Illuminate\Database\Eloquent\Model;

class MT4Daily extends Model
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt4_daily';

    protected $guarded = ['id'];

    protected $perPage = 50;
}
