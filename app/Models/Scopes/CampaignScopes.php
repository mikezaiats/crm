<?php

namespace App\Models\Scopes;

use App\Models\TransactionType;
use Illuminate\Support\Facades\DB;

trait CampaignScopes
{
    public function scopeStatistics($query)
    {
        $deposit_tran_ids = TransactionType::query()->whereIn('key', ['deposit','deposit_correction'])->pluck('id')->toArray();
        $deposit_tran_ids = implode(',', (array) $deposit_tran_ids);

        return $query
            ->selectRaw(
                'campaigns.*,
                SUM(count) as total_views ,
                count(DISTINCT (ip)) as unique_views'
            )
            ->from(
                DB::raw(
                    "(SELECT cam.* ,
                    count(DISTINCT (app.id)) as registered_users,
                    count(DISTINCT (transaction.application_id)) as has_deposited
                    FROM campaigns AS cam
                    LEFT join applications as app
                    on (app.referral_value_id LIKE CONCAT('%' , cam.name, '/%')
                    or app.referral_value_id LIKE cam.name )
                    AND app.deleted_at IS NULL
                    LEFT join transactions as transaction
                    on transaction.application_id = app.id
                    AND status = 1 AND transaction_type_id in ($deposit_tran_ids)
                    AND transaction.deleted_at IS NULL
                    GROUP BY cam.id) as campaigns
                    left join campaign_views as cv on cv.campaign_id = campaigns.id"
                )
            )
            ->groupBy('campaigns.id');
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeDisplayName($query, $name)
    {
        return $query->where('display_name', 'like', '%'.$name.'%');
    }

    public function scopeAssignContact($query, $user_id)
    {
        return $query->where('user_id', $user_id);
    }
}
