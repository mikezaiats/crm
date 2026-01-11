<?php

namespace App\Models;

use App\Models\Scopes\SliderScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Slider extends TranslationModel
{
    use SoftDeletes;
    use SliderScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'countries' => 'array',
    ];

    protected $translatable = ['attachment', 'title', 'description'];

    protected $perPage = 50;
}
