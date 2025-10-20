<?php

namespace App\Models\Scopes;

trait ManafBankLookupScopes
{
    public function scopeBankNameEn($query, $name)
    {
        return $query->where('bank_name_en', 'like', '%'.$name.'%');
    }

    public function scopeBankNameAr($query, $name)
    {
        return $query->where('bank_name_ar', 'like', '%'.$name.'%');
    }

    public function scopeBankCode($query, $name)
    {
        return $query->where('bank_code', 'like', '%'.$name.'%');
    }
}
