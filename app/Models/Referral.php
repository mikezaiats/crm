<?php

namespace App\Models;

use App\Models\Scopes\ReferralScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Referral extends TranslationModel
{
    use SoftDeletes;
    use ReferralScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['name'];

    public static $partnership_referrals = [
        'ib',
        'agent',
        'agent-corporate',
        'whitelabel',
        'referral',
        'affiliate',
        'hybrid',
    ];

    public static $marketing_referrals = [
        'campaign',
    ];

    public static $mobile_referrals = [
        'mobile-app',
    ];

    public static $ingot_ae_referrals = [
        'ingot.ae',
    ];

    public static $expo_dubai = [
        'expo-dubai-2025',
    ];

    public static $organic_referrals = [
        'google_ads',
        'google',
        'facebook',
        'twitter',
        'linkedin',
        'instagram',
        'youtube',
        'mobile-app'
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($referral) {
            $referral->applications()->delete();
            $referral->campaignLead()->update(['referral_id' => null]);
        });
    }

    public function campaignLead()
    {
        return $this->hasMany(CampaignLead::class);
    }

    public function campaign()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_referral');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
