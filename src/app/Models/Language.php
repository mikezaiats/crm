<?php

namespace App\Models;

use App\Models\Scopes\LanguageScopes;

use App\Traits\Cacheable;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Language extends TranslationModel
{
    use SoftDeletes;
    use LanguageScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public const DIRECTIONS = [
        'ltr', 'rtl',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    protected $casts = [
        'country_ids' => 'array',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($language) {
            $language->users()->update(['pref_lang' => null]);
        });
    }

    public function users()
    {
        return $this->hasMany(User::class, 'pref_lang');
    }
}
