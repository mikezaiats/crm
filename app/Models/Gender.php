<?php

namespace App\Models;

use App\Models\Scopes\GenderScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gender extends TranslationModel
{
    use HasFactory;
    use GenderScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    public static function getGenders()
    {
        return self::getTranslatedContent(self::with(['translations'])->get(), session('locale'));
    }
}
