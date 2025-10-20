<?php

namespace App\Models\MTSync\Real;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MTRealUser extends Model
{
    protected $connection = 'meta_trader_real';

    protected $table = 'users';

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function account(): BelongsTo
    {
        return $this->belongsTo(MTRealAccount::class, 'account_id');
    }
}
