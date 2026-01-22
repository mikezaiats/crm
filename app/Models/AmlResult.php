<?php

namespace App\Models;

use App\Models\Scopes\AmlResultScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class AmlResult extends Model
{
    use TimezoneAware;
    use AmlResultScopes;
    use ActivityLog;

    public static $TYPES = [
        'Adverse Media' => 'Adverse Media',
        'Insolvency' => 'Insolvency',
        'Sanctions' => 'Sanctions',
        'Disqualified Director' => 'Disqualified Director',
        'Regulation Enforcement List' => 'Regulation Enforcement List',
        'Politically Exposed Person' => 'Politically Exposed Person',
        'People of Interest' => 'People of Interest',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'result' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
