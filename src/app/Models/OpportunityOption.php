<?php

namespace App\Models;

use App\Models\Scopes\OpportunityOptionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class OpportunityOption extends TranslationModel
{
    use SoftDeletes;
    use OpportunityOptionScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '0' => 'Inactive',
        '1' => 'Active',
    ];

    protected $guarded = ['id'];

    protected $translatable = ['display_name'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($option) {
            $option->appOpportunityOptions()->delete();
        });
    }

    public static function getOpportunityOptions()
    {
        return self::getTranslatedContent(self::query()->where('active', '1')->with(['translations'])->get(), session('locale'))->pluck('display_name', 'id');
    }

    public function appOpportunityOptions()
    {
        return $this->hasMany(AppOpportunityOption::class);
    }
}
