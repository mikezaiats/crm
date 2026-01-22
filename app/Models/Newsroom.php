<?php

namespace App\Models;

use App\Models\Scopes\NewsroomScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Newsroom extends TranslationModel
{
    use SoftDeletes;
    use NewsroomScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['title', 'description', 'thumbnail'];

    protected $casts = [
        'article_date' => 'datetime',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }
}
