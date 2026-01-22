<?php

namespace App\Models;

use App\Models\Scopes\CompanyTypeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyType extends TranslationModel
{
    use HasFactory;
    use CompanyTypeScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'websites' => 'array',
    ];

    protected $translatable = ['type'];

    public static function getCompanyTypes()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function company()
    {
        return $this->hasMany(Company::class);
    }
}
