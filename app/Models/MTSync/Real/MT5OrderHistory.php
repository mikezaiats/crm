<?php

namespace App\Models\MTSync\Real;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5OrderHistory extends BaseModel
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt5_orders_history';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time_setup' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }
}
