<?php

namespace App\Models;

use App\Models\Scopes\BusinessSectorScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessSector extends TranslationModel
{
    use HasFactory;
    use BusinessSectorScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $risk_rates = [
        'low',
        'medium',
        'high',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($sector) {
            $sector->userExtra()->update(['business_sector_id' => null]);
        });
    }

    public static function getBusinessSectors()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userExtras()
    {
        return $this->hasMany(UserExtra::class);
    }
}
