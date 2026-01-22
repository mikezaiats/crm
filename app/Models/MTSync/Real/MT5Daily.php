<?php

namespace App\Models\MTSync\Real;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Daily extends Model
{
    protected $connection = 'meta_trader_real';

    protected $table = 'mt5_daily';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }
}
