<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CellxpertDefaultRule extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'country_ids' => 'array',
    ];

    protected $perPage = 50;

    public static function getAffiliateGroup($app_type_id, $country_id)
    {
        return self::where('app_type_id', $app_type_id)->whereJsonContains('country_ids', (string) $country_id)->pluck('affiliate_id')->first();
    }
}
