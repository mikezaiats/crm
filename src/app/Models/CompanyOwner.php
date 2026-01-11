<?php

namespace App\Models;

use App\Models\Scopes\CompanyOwnerScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyOwner extends Model
{
    use SoftDeletes;
    use CompanyOwnerScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
