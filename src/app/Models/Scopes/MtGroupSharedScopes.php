<?php

namespace App\Models\Scopes;

trait MtGroupSharedScopes
{
    public function scopeGroupId($query, $id)
    {
        return $query->where('mt_group_id', $id);
    }

    public function scopeTradingPlatformId($query, $trading_platform_id)
    {
        return $query->whereHas('mtGroup', function ($query) use ($trading_platform_id) {
            $query->where('trading_platform_id', $trading_platform_id);
        });
    }

    public function scopeApplicationId($query, $id)
    {
        return $query->where(function ($i) use ($id) {
            $i->where('application_id', (int) preg_replace('/[^0-9.]+/', '', $id))
                ->orWhereHas('mtAccount', function ($m) use ($id) {
                    $m->where('application_id', $id);
                });
        });
    }

    public function scopeMtAccountLogin($query, $mt_account_id)
    {
        return $query->whereHas('mtAccount', function ($query) use ($mt_account_id) {
            $query->where('login', $mt_account_id);
        });
    }

    public function scopeGroupName($query, $group_name)
    {
        return $query->whereHas('mtGroup', function ($query) use ($group_name) {
            $query->where('name', $group_name);
        });
    }
}
