<?php

namespace App\Models;

use App\Models\Scopes\MtGroupSpecSwapScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class MtGroupSpecSwap extends Model
{
    use TimezoneAware;
    use MtGroupSpecSwapScopes;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function offerAccountType()
    {
        return $this->belongsTo(OfferAccountType::class);
    }
}
