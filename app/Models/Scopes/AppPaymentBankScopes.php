<?php

namespace App\Models\Scopes;

trait AppPaymentBankScopes
{
    public function scopeAccountNumber($query, $account_number)
    {
        return $query->where('account_number', 'like', '%'.$account_number.'%');
    }

    public function scopeBankName($query, $bank_name)
    {
        return $query->where('bank_name', 'like', '%'.$bank_name.'%');
    }

    public function scopeCountryId($query, $country_id)
    {
        return $query->where('country_id', $country_id);
    }

    public function scopeIban($query, $iban)
    {
        return $query->where('iban', 'like', '%'.$iban.'%');
    }

    public function scopeBeneficiaryName($query, $beneficiary_name)
    {
        return $query->where('beneficiary_name', 'like', '%'.$beneficiary_name.'%');
    }

    public function scopePaymentGatewayId($query, $payment_gateway)
    {
        return $query->where('payment_gateway_id', $payment_gateway);
    }
}
