<?php

namespace App\Models\Scopes;

trait SubscriptionScopes
{
    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%'.$email.'%');
    }
}
