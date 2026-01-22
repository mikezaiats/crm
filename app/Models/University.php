<?php

namespace App\Models;

use App\Models\Scopes\UniversityScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class University extends TranslationModel
{
    use SoftDeletes;
    use UniversityScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
