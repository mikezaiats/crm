<?php

namespace App\Models;

use App\Models\Scopes\ProvinceScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Province extends TranslationModel
{
    use SoftDeletes;
    use ProvinceScopes;
    use TimezoneAware;
    use ActivityLog;

    public $timestamps = true;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($province) {
            $province->cities()->delete();
        });
    }

    public function cities()
    {
        return $this->hasMany(City::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public static function getProvinces()
    {
        return self::getTranslatedContent(self::with(['translations'])->get(), session('locale'))->sortBy('name');
    }
}
