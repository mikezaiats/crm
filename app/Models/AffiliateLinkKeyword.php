<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Scopes\AffiliateLinkKeywordScopes;

class AffiliateLinkKeyword extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use AffiliateLinkKeywordScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function mtGroup()
    {
        return $this->belongsTo(MtGroup::class, 'group_id');
    }
}
