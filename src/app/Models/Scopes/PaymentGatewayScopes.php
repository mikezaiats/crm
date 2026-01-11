<?php

namespace App\Models\Scopes;

trait PaymentGatewayScopes
{
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($c) {
                $c->whereJsonLength('countries', '>', 0)
                ->orWhereJsonLength('countries_withdraw', '>', 0);
            })->whereJsonLength('websites', '>', 0);
        });
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeSlug($query, $slug)
    {
        return $query->where('slug', 'like', '%' . $slug . '%');
    }

    public function scopeFinanceable($query)
    {
        return $query->where('financeable', 1);
    }

    public function scopeInFinanceable($query)
    {
        return $query->where('financeable', 0);
    }

    public function scopeCountry($query, $country)
    {
        return $query->whereJsonContains('countries', (string) $country);
    }

    public function scopeWebsite($query, $website)
    {
        return $query->whereJsonContains('websites', (string) $website);
    }

    public function scopeCurrency($query, $currency)
    {
        $currency = (array) $currency;

        $query->where(function ($q) use ($currency) {
            foreach ($currency as $index => $curr) {
                $method = $index === 0 ? 'whereJsonContains' : 'orWhereJsonContains';
                $q->{$method}('currencies', (string) $curr);
            }
        });

        return $query;
    }
}
