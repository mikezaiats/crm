<?php

namespace App\Models\Scopes;

trait CompanyHoldersOwnersScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%'.$email.'%');
    }
}
