<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferScenarioGroup extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public $perPage = 50 ;

    protected $guarded = ['id'];

    public function applications()
    {
        return $this->belongsToMany(Application::class, 'offer_scenario_group_application');
    }

    public function defaultTerms()
    {
        return $this->belongsTo(OfferTerm::class, 'terms_id');
    }

    public function getScenarioName($affiliate_website_id)
    {
        return $this->offerScenarios()->whereHas('mtGroup', function ($mtGroup) use ($affiliate_website_id) {
            $mtGroup->where('affiliate_website_id', $affiliate_website_id);
        })->first()?->name;
    }

    public function getAppsAttribute()
    {
        return $this->applications()
            ->with('mainUser')
            ->get()
            ->pluck('mainUser.full_name')
            ->implode(', ');
    }

    public function offerScenarios()
    {
        return $this->hasMany(OfferScenario::class);
    }

    public function appOfferScenarioGroups()
    {
        return $this->hasMany(AppOfferScenarioGroup::class);
    }

    public function globalScenario()
    {
        return $this->hasMany(OfferScenario::class)->whereHas('mtGroup', function ($group) {
            $group->whereHas('affiliateWebsite', function ($website) {
                $website->where('iso', 'global');
            });
        });
    }

    public function noneGlobalScenario()
    {
        return $this->hasMany(OfferScenario::class)->whereHas('mtGroup', function ($group) {
            $group->whereHas('affiliateWebsite', function ($website) {
                $website->where('iso', '!=', 'global');
            });
        });
    }
}
