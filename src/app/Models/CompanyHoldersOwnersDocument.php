<?php

namespace App\Models;

use App\Models\Scopes\CompanyHoldersOwnersDocumentScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyHoldersOwnersDocument extends Model
{
    use SoftDeletes;
    use CompanyHoldersOwnersDocumentScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function companyHoldersOwners()
    {
        return $this->belongsTo(CompanyHoldersOwners::class);
    }
}
