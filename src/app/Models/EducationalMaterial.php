<?php

namespace App\Models;

use App\Models\Scopes\EducationalMaterialScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationalMaterial extends TranslationModel
{
    use SoftDeletes;
    use EducationalMaterialScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['title', 'description', 'link', 'thumbnail'];

    protected $casts = [
        'websites' => 'array',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function educationalMaterialCategory()
    {
        return $this->belongsTo(EducationalMaterialCategory::class);
    }
}
