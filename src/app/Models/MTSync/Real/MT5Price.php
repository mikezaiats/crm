<?php

namespace App\Models\MTSync\Real;

use Illuminate\Database\Eloquent\Model;

class MT5Price extends Model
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
