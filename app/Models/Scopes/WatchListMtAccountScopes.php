<?php

namespace App\Models\Scopes;

trait WatchListMtAccountScopes
{
    public function scopeMtAccountId($query, $id)
    {
        return $query->where('mt_account_id', $id);
    }
}
