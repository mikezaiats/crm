<?php

namespace App\Models;

use App\Models\Scopes\MaritalStatusScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaritalStatus extends TranslationModel
{
    use HasFactory;
    use MaritalStatusScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = ['status'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($status) {
            $status->userExtras()->update(['marital_status_id' => null]);
        });
    }

    public static function getStatuses()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userExtras()
    {
        return $this->hasMany(UserExtra::class);
    }
}
