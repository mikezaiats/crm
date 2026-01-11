<?php

namespace App\Models;

use App\Models\Scopes\EducationalArticleScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationalArticle extends TranslationModel
{
    use SoftDeletes;
    use EducationalArticleScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    public const EXPERIENCE_LEVEL = ['beginner', 'intermediate', 'expert'];

    protected $guarded = ['id'];

    protected $casts = [
        'websites' => 'array',
    ];

    protected $perPage = 50;

    protected $translatable = ['title', 'overview', 'description', 'outcome'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function next($article_id)
    {
        return self::query()->where('id', '>', $article_id)->first();
    }

    public function previous($article_id)
    {
        return self::query()->where('id', '<', $article_id)->orderBy('id', 'desc')->first();
    }
}
