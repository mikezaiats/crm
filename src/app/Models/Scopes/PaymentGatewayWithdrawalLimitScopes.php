<?php

namespace App\Models\Scopes;

trait PaymentGatewayWithdrawalLimitScopes
{
    public function scopeEnabled($query, $status = true)
    {
        return $query->where('enabled', $status);
    }

    public function scopeByLimitType($query, $type)
    {
        return $query->where('limit_type', $type);
    }

    public function scopeForUser($query, $user)
    {
        return $query->where(function ($query) use ($user) {
            $query->whereNull('countries')
                ->orWhereJsonContains('countries', (string) $user->country_id);
        });
    }

    public function scopeForPaymentGateway($query, $paymentGatewayId)
    {
        return $query->where('payment_gateway_id', $paymentGatewayId);
    }
}
