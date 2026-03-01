<?php

namespace App\Models\MTSync\Real;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MTRealUser extends BaseModel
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
