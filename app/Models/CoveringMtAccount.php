<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CoveringMtAccount extends Pivot
{
    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $table = 'covering_mt_accounts';

    public function coveringMtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class, 'covering_mt_account_id');
    }

    public function coveredMtAccount(): BelongsTo
    {
        return $this->belongsTo(MtAccount::class, 'covered_mt_account_id');
    }
}
