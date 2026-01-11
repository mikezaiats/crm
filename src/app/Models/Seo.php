<?php

namespace App\Models;

use App\Models\Scopes\SeoScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seo extends TranslationModel
{
    use SoftDeletes;
    use SeoScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'title',
        'description',
        'keywords',
        'image',
    ];

    protected $perPage = 50;
}
