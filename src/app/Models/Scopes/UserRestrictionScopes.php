<?php

namespace App\Models\Scopes;

trait UserRestrictionScopes
{
    public function scopeApplicationId($query, $id)
    {
        return $query->whereHas('user', function ($u) use ($id) {
            $u->where('application_id', $id);
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->whereHas('user', function ($u) use ($email) {
            $u->email($email);
        });
    }

    public function scopeName($query, $name)
    {
        return $query->whereHas('user', function ($u) use ($name) {
            $u->name($name);
        });
    }
}
