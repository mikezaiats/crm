<?php

namespace App\Models\Scopes;

trait ContactRequestScopes
{
    public function scopeContactRequestSubjectId($query, $id)
    {
        return $query->where('contact_request_subject_id', $id);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeEmail($query, $email)
    {
        return $query->where('email', 'like', '%'.$email.'%');
    }

    public function scopePhone($query, $phone)
    {
        return $query->where('phone', 'like', '%'.$phone.'%');
    }

    public function scopeCity($query, $city)
    {
        return $query->where('city', 'like', '%'.$city.'%');
    }
}
