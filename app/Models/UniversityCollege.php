<?php

namespace App\Models;

use App\Models\Scopes\UniversityCollegeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniversityCollege extends TranslationModel
{
    use SoftDeletes;
    use UniversityCollegeScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public function university()
    {
        return $this->belongsTo(University::class);
    }
}
