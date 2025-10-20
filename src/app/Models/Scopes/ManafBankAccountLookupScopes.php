<?php

namespace App\Models\Scopes;

trait ManafBankAccountLookupScopes
{
    public function scopeAccountNumber($query, $account_number)
    {
        return $query->where('account_number', 'like', '%'.$account_number.'%');
    }
}
