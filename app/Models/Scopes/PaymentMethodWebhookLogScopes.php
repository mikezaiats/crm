<?php

namespace App\Models\Scopes;

trait PaymentMethodWebhookLogScopes
{
    public function scopePaymentGatewayId($query, $paymentGatewayId)
    {
        return $query->where('payment_gateway_id', $paymentGatewayId);
    }

    public function scopeCreatedAtTo($query, $created_to)
    {
        return $query->whereDate('created_at', '<=', $created_to);
    }

    public function scopeCreatedAtFrom($query, $created_from)
    {
        return $query->whereDate('created_at', '>=', $created_from);
    }

    public function scopeContent($query, $content)
    {
        return $query->where('response', 'like', '%' . $content . '%');
    }

    public function scopeUsername($query, $username)
    {
        return $query->whereHas('user', function ($query) use ($username) {
            $query->name($username);
        });
    }
}
