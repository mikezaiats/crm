<?php

namespace App\Models\Scopes;

trait WebinarGuestUserScopes
{
    public function scopeName($query, $name)
    {
        return $query->where(function ($q) use ($name) {
            $user_name = explode(' ', $name);
            $first_name = $user_name[0];
            if (count($user_name) > 1) {
                $last_name = $user_name[count($user_name) - 1];
            }

            $q->where('first_name', 'like', '%' . $first_name . '%');
            if (!empty($last_name)) {
                $q->where('last_name', 'like', '%' . $last_name . '%');
            } else {
                $q->orWhere('last_name', 'like', '%' . $first_name . '%');
            }
        });
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%' . $email . '%');
    }

    public function scopeMobile($query, $phone)
    {
        return $query->where('mobile', 'like', '%' . $phone . '%');
    }
}
