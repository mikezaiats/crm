<?php

namespace App\Models\Scopes;

use Carbon\Carbon;

trait WebinarUserScopes
{
    public function scopeSource($query, $source)
    {
        return $query->where('source', 'like', '%' . $source . '%');
    }

    public function scopeAffiliateWebsite($query, $aff_web)
    {
        return $query->whereHas('affiliateWebsite.regulationEntity', function ($r) use ($aff_web) {
            $r->where('id', $aff_web);
        });
    }

    public function scopeName($query, $name)
    {
        return $query->where(function ($a) use ($name) {
            $a->whereHas('user', fn ($user) => $user->name($name))
                ->orWhereHas('webinarGuestUsers', fn ($guset) => $guset->name($name));
        });
    }

    public function scopeWebinarName($query, $name)
    {
        return $query->where(function ($a) use ($name) {
            $a->whereHas('webinar', fn ($t) => $t->title($name));
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->where(function ($a) use ($email) {
            $a->whereHas('user', fn ($user) => $user->email($email))
                ->orWhereHas('webinarGuestUsers', fn ($guset) => $guset->email($email));
        });
    }

    public function scopeFromDate($query, $date)
    {
        $startOfDay = Carbon::parse($date)->startOfDay();

        return $query->where('created_at', '>=', $startOfDay);
    }

    public function scopeToDate($query, $date)
    {
        $endOfDay = Carbon::parse($date)->endOfDay();

        return $query->where('created_at', '<=', $endOfDay);
    }

    public function scopePhone($query, $phone)
    {
        return $query->where(function ($a) use ($phone) {
            $a->whereHas('user', fn ($user) => $user->phone($phone))
                ->orWhereHas('webinarGuestUsers', fn ($guset) => $guset->mobile($phone));
        });
    }

    public function scopeCountry($query, $country)
    {
        return $query->where(function ($q) use ($country) {
            $q->whereHas('user', function ($u) use ($country) {
                $u->whereHas('country', fn ($c) => $c->name($country));
            })->orWhereHas('webinarGuestUsers', function ($guset) use ($country) {
                $guset->whereHas('country', fn ($c) => $c->name($country));
            });
        });
    }
}
