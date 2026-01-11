<?php

namespace App\Models;

use App\Models\Scopes\OrderTypeScopes;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderType extends TranslationModel
{
    use HasFactory;
    use OrderTypeScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    public static $cancelables = [
        '1' => 'yes',
        '0' => 'no',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];

    public static $risk_kpi_orders = [
        'update_account_leverage',
        'open_a_real_account'
    ];

    protected $perPage = 50;

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function emailTagSubType()
    {
        return $this->morphMany(EmailTagSubType::class, 'model_type');
    }

    public function internalRequest(): HasMany
    {
        return $this->hasMany(InternalRequest::class);
    }
}
