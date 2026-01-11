<?php

namespace App\Models\Scopes;

trait AppPaymentGatewayScopes
{
    public function scopeAccountNumber($query, $account_number)
    {
        return $query->where('account_number', 'like', '%' . $account_number . '%');
    }

    public function scopePaymentGatewayId($query, $payment_gateway)
    {
        return $query->where('payment_gateway_id', $payment_gateway);
    }
}
