<?php

namespace App\Observers;

use App\Models\AppOffer;
use App\Models\AppOfferLog;

class AppOfferObserver
{
    public function saved(AppOffer $app_offer)
    {
        if ($app_offer->isDirty()) {
            AppOfferLog::create([
                'display_name' => $app_offer->display_name,
                'app_offer_id' => $app_offer->id,
                'application_id' => $app_offer->application_id,
                'trading_platform_ids' => $app_offer->trading_platform_ids,
                'currency_id' => $app_offer->currency_id,
                'status' => $app_offer->status,
                'approval_date' => $app_offer->approval_date,
                'comment' => $app_offer->comment,
                'deduct_scalping' => $app_offer->deduct_scalping ?? 0,
            ]);
        }
    }
}
