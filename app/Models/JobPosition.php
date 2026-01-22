<?php

namespace App\Models;

use App\Models\Scopes\JobPositionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosition extends TranslationModel
{
    use HasFactory;
    use JobPositionScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($position) {
            $position->userExtras()->update(['job_position_id' => null]);
        });
    }

    public static function getJobPositions()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userExtras()
    {
        return $this->hasMany(UserExtra::class);
    }
}
