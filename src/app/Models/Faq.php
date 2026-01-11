<?php

namespace App\Models;

use App\Models\Scopes\FaqScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends TranslationModel
{
    use SoftDeletes;
    use FaqScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['question', 'answer'];

    protected $casts = [
        'websites' => 'array',
    ];

    public function getMorphClass()
    {
        return 'Faq';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function faqCategory()
    {
        return $this->belongsTo(FaqCategory::class);
    }
}
