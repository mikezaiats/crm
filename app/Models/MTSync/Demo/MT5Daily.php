<?php

namespace App\Models\MTSync\Demo;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Daily extends BaseModel
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt5_daily';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTDemoAccount::class, 'account_id');
    }
}
