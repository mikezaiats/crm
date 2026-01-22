<?php

namespace App\Models\Scopes;

trait ExpoCampaignLeadScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopePhone($query, $phone)
    {
        return $query->where('phone', 'like', '%' . $phone . '%');
    }
}
