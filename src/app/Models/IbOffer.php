<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IbOffer extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $max_limit = 999;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function mtAccount()
    {
        return $this->belongsTo(MtAccount::class);
    }

    public function getOrderData($offer_id)
    {
        $order = Order::query()->whereJsonContains('extra_data', ['offer_id' => $offer_id])->first();
        $details = null;
        if ($order) {
            $extra_data = $order->extra_data;
            $details['currency'] = isset($extra_data['currency']) ? Currency::query()->where('id', $extra_data['currency'])?->value('code') : '-';
            $platform = isset($extra_data['trading_platform']) ? TradingPlatform::query()->whereIn('id', (array) $extra_data['trading_platform'])->pluck('name')->toArray() : [];
            $platform = strtoupper(implode(', ', $platform));
            $details['platform'] = $platform ?? '-';
            $details['status'] = Order::$statuses[$order->status];
        }

        return $details;
    }
}
