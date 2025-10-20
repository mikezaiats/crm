<?php

namespace App\Models\MTSync\Demo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MT5Position extends Model
{
    protected $connection = 'meta_trader_demo';

    protected $table = 'mt5_positions';

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'time_created' => 'datetime',
        'time_updated' => 'datetime',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTDemoAccount::class, 'account_id');
    }
}
