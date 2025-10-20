<?php

namespace App\Models\Scopes;

trait PaymentGatewayConfigScopes
{
    public function scopeAffiliateWebsiteId($query, $id)
    {
        return $query->where('affiliate_website_id', $id);
    }

    public function scopePaymentGatewayId($query, $id)
    {
        return $query->where('payment_gateway_id', $id);
    }

    public function scopeConfigKey($query, $key)
    {
        return $query->where('key', 'like', '%' . $key . '%');
    }

    public function scopeConfigValue($query, $value)
    {
        return $query->where('value', 'like', '%' . $value . '%');
    }
}
