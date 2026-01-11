<?php

namespace App\Models\Scopes;

trait TemporaryFundScopes
{
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeAppId($query, $id)
    {
        return $query->where('application_id', (int) preg_replace('/[^0-9.]+/', '', $id));
    }

    public function scopeCreatedAtFrom($query, $date)
    {
        return $query->whereDate('created_at', '>=', $date);
    }

    public function scopeCreatedAtTo($query, $date)
    {
        return $query->whereDate('created_at', '<=', $date);
    }

    public function scopePaymentGateway($query, $payment_gateway_id)
    {
        return $query->where('payment_gateway_id', $payment_gateway_id);
    }
}
