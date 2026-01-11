<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class EducationalMaterialCategory extends TranslationModel
{
    use SoftDeletes;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($category) {
            $category->educationalMaterials()->update(['educational_material_category_id' => null]);
        });
    }

    public static function getEducationalMaterialCategoriesiews()
    {
        $affiliate_website_id = AffiliateWebsite::query()->where('name', host_name())->value('id');

        $material_categories_arr = EducationalMaterialCategory::whereHas('educationalMaterials', function ($e) use ($affiliate_website_id) {
            $e->whereJsonContains('websites', (string) $affiliate_website_id);
        })->get();

        return EducationalMaterialCategory::getTranslatedContent($material_categories_arr, session('locale'));
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function educationalMaterials()
    {
        return $this->hasMany(EducationalMaterial::class);
    }
}
