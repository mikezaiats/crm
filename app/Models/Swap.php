<?php

namespace App\Models;

use App\Models\Scopes\SwapScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Swap extends Model
{
    use SoftDeletes;
    use SwapScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function swapCategory()
    {
        return $this->belongsTo(SwapCategory::class);
    }
}
