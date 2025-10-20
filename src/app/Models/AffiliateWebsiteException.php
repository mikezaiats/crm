<?php

namespace App\Models;

use App\Models\Scopes\AffiliateWebsiteExceptionScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AffiliateWebsiteException extends Model
{
    use SoftDeletes;
    use AffiliateWebsiteExceptionScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'country_ids' => 'array',
    ];

    public static $sources = [
        'all' => 'All Traffic',
        'referral' => 'Referral',
        'organic' => 'Organic',
    ];

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function redirectAffiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class, 'redirect_affiliate_website_id');
    }
}
