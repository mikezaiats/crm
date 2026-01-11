<?php

namespace App\Models\MTSync\Demo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT4Trade extends Model
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt4_trades';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'open_time' => 'datetime',
        'close_time' => 'datetime',
    ];

    public const OPENED_TRADE_DATE = '1970-01-01 00:00:00';

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTDemoAccount::class, 'account_id');
    }
}
