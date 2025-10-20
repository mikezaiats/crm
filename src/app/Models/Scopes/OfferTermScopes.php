<?php

namespace App\Models\Scopes;

trait OfferTermScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }
}
