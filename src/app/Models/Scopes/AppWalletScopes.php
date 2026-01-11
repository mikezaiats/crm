<?php

namespace App\Models\Scopes;

trait AppWalletScopes
{
    public function scopeName($query, $name)
    {
        return $query->whereHas('application', function ($q) use ($name) {
            $q->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            })->orWhereHas('company', function ($c) use ($name) {
                $c->name($name);
            });
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->whereHas('application', function ($q) use ($email) {
            $q->whereHas('user', function ($u) use ($email) {
                $u->where('email', 'like', '%' . $email . '%');
            });
        });
    }

    public function scopeCountry($query, $country)
    {
        return $query->whereHas('application', function ($a) use ($country) {
            $a->whereHas('user', function ($u) use ($country) {
                $u->whereIn('country_id', $country);
            });
        });
    }

    public function scopeCurrency($query, $currency)
    {
        return $query->whereHas('currency', function ($a) use ($currency) {
            $a->whereIn('code', $currency);
        });
    }
}
