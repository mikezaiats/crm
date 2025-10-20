<?php

namespace App\Models;

use App\Models\Scopes\CorporateEventScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class CorporateEvent extends TranslationModel
{
    use SoftDeletes;
    use CorporateEventScopes;
    use TimezoneAware;
    use ActivityLog;

    public const TITLES = [
        'Dividends',
        'Stock Split',
        'Reverse stock Split',
        'Mergers',
        'Acquisitions',
        'Earnings',
        'Meetings',
        'Other',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['notes'];

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
