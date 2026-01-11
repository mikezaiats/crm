<?php

namespace App\Models\Scopes;

trait PaymentGatewayExceptionScopes
{
    public function scopePaymentGatewayId($query, $id)
    {
        return $query->where('payment_gateway_id', $id);
    }
}
