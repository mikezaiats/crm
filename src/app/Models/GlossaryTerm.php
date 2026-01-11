<?php

namespace App\Models;

use App\Models\Scopes\GlossaryTermScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class GlossaryTerm extends TranslationModel
{
    use SoftDeletes;
    use GlossaryTermScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Sluggable;

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected $translatable = [
        'term',
        'definition',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'term',
            ],
        ];
    }
}
