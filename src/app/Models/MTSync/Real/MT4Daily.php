<?php

namespace App\Models\MTSync\Real;

use App\Traits\CalculatedAttributes;
use Illuminate\Database\Eloquent\Model;

class MT4Daily extends Model
{
    use CalculatedAttributes;

    protected $connection = 'meta_trader_real';

    protected $table = 'mt4_daily';

    protected $guarded = ['id'];

    protected $perPage = 50;
}
