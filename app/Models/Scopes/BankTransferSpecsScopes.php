<?php

namespace App\Models\Scopes;

trait BankTransferSpecsScopes
{
    public function scopeCountry($query, $country)
    {
        return $query->where('country_id', $country);
    }

    public function scopeAccountNumber($query, $account_number)
    {
        return $query->where('account_number', $account_number);
    }

    public function scopeSwiftCode($query, $swift_code)
    {
        return $query->where('swift_code', $swift_code);
    }

    public function scopeIban($query, $iban)
    {
        return $query->where('iban', $iban);
    }

    public function scopeRouting($query, $routing)
    {
        return $query->where('routing', $routing);
    }
}
