<?php

namespace App\Models;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class FaqCategory extends TranslationModel
{
    use SoftDeletes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Sluggable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['name'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function ($cat) {
            $cat->faqs()->delete();
        });
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }
}
