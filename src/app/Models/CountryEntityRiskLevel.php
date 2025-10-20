<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CountryEntityRiskLevel extends Model
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    public const RISK_RATING = [
        '1' => 'low_risk',
        '2' => 'meduim_risk',
        '3' => 'high_risk',
        '4' => 'enhanced_high_risk',
        '5' => 'black_listed_risk',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function affiliateWebsite(): BelongsTo
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function getRiskLevel()
    {
        $level = self::RISK_RATING[$this->risk_level] ?? '-';

        return __('content.' . $level);
    }
}
