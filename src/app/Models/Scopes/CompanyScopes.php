<?php

namespace App\Models\Scopes;

trait CompanyScopes
{
    public function scopeName($query, $company_name)
    {
        return $query->where('company_name', 'like', '%'.$company_name.'%');
    }

    public function scopeType($query, $type)
    {
        return $query->where('company_type', 'like', '%'.$type.'%');
    }

    public function scopeNumber($query, $number)
    {
        return $query->where('company_number', 'like', '%'.$number.'%');
    }
}
