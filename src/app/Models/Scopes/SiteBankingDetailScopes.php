<?php

namespace App\Models\Scopes;

trait SiteBankingDetailScopes
{
    public function scopeBeneficiaryBank($query, $bank)
    {
        return $query->where('beneficiary_bank', 'like', '%' . $bank . '%');
    }

    public function scopeBeneficiaryName($query, $name)
    {
        return $query->where('beneficiary_name', 'like', '%' . $name . '%');
    }

    public function scopeBeneficiaryAccountNumber($query, $number)
    {
        return $query->where('beneficiary_account_number', 'like', '%' . $number . '%');
    }
}
