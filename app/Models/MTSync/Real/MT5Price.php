<?php

namespace App\Models\MTSync\Real;

use App\Models\BaseModel;

class MT5Price extends BaseModel
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt5_prices';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time' => 'datetime',
    ];

    public static function getSymbolPrice($symbol)
    {
        return self::query()->where('symbol', $symbol)->first()?->toArray();
    }
}
