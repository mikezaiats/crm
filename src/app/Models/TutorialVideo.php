<?php

namespace App\Models;

use App\Models\Scopes\TutorialVideoScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class TutorialVideo extends TranslationModel
{
    use SoftDeletes;
    use TutorialVideoScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['title', 'link', 'thumbnail'];

    protected $casts = [
        'websites' => 'array',
        'countries' => 'array',
    ];
}
