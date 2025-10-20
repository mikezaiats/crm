<?php

namespace App\Models;

use App\Models\Scopes\UserTitleScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserTitle extends TranslationModel
{
    use HasFactory;
    use UserTitleScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($title) {
            $title->userExtras()->update(['user_title_id' => null]);
        });
    }

    public static function getTitles()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userExtras()
    {
        return $this->hasMany(UserExtra::class);
    }
}
