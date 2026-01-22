<?php

namespace App\Models;

use App\Models\Scopes\OfferAccountTypeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfferAccountType extends TranslationModel
{
    use HasFactory;
    use OfferAccountTypeScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $classifications = [
        '1' => 'retail',
        '2' => 'professional',
    ];

    public static $swapFreeTypes = [
        -2 => 'not_exists',
        -1 => 'optional',
        0 => 'no',
        1 => 'yes',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['products', 'description', 'commissions', 'commissions_future', 'spread_type' , 'brief', 'leverage'];

    protected $casts = [
        'authorized_regions' => 'array',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($specs) {
            $specs->mtGroups()->update(['mt_group_spec_id' => null]);
            $specs->mtGroupSpecSwap()->update(['mt_group_spec_id' => null]);
        });
    }

    public function mtGroups()
    {
        return $this->hasMany(MtGroup::class, 'mt_group_spec_id');
    }

    public function mtGroupSpecSwap()
    {
        return $this->hasMany(MtGroupSpecSwap::class, 'mt_group_spec_id');
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function offerScenarios()
    {
        return $this->hasMany(OfferScenario::class, 'offer_account_type_id');
    }
}
