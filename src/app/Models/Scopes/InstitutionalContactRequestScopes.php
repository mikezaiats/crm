<?php

namespace App\Models\Scopes;

trait InstitutionalContactRequestScopes
{
    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%'.$email.'%');
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
