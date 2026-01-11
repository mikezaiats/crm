<?php

namespace App\Models;

use App\Models\Scopes\PromotionSliderScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class PromotionSlider extends TranslationModel
{
    use SoftDeletes;
    use PromotionSliderScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'attachment',
        'title',
        'description',
    ];

    protected $casts = [
        'websites' => 'array',
        'countries' => 'array',
        'app_types' => 'array',
    ];

    protected $perPage = 50;
}
