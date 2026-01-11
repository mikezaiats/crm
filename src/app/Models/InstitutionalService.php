<?php

namespace App\Models;

use App\Models\Scopes\InstitutionalServiceScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class InstitutionalService extends TranslationModel
{
    use SoftDeletes;
    use InstitutionalServiceScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['type'];

    public static function getInstitutionalServices()
    {
        return self::getTranslatedContent(self::get(), session('locale'));
    }
}
