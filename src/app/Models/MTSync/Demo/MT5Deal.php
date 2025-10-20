<?php

namespace App\Models\MTSync\Demo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Deal extends Model
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt5_deals';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTDemoAccount::class, 'account_id');
    }
}
