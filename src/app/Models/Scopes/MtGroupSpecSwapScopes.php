<?php

namespace App\Models\Scopes;

trait MtGroupSpecSwapScopes
{
    public function scopeMtGroupSpecId($query, $id)
    {
        return $query->where('mt_group_spec_id', $id);
    }

    public function scopeSymbol($query, $symbol)
    {
        return $query->where('symbol', 'like', '%'.$symbol.'%');
    }
}
