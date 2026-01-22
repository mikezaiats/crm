<?php

namespace App\Models;

use App\Models\Scopes\MtGroupAllocationScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MtGroupAllocation extends Model
{
    use SoftDeletes;
    use MtGroupAllocationScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($allocation) {
            $allocation->mtGroup()->update(['mt_group_allocation_id' => null]);
        });

        static::updating(function ($allocation) {
            $allocation->mtGroup()->touch();
        });
    }

    public function mtGroup()
    {
        return $this->hasMany(MtGroup::class);
    }
}
