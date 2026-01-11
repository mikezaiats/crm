<?php

namespace App\Models\Scopes;

trait ContractScopes
{
    public function scopeType($query, $type)
    {
        return $query->where('type', 'like', '%' . $type . '%');
    }

    public function scopeAccountType($query, $type_id)
    {
        return $query->where('account_type_id', $type_id);
    }
}
