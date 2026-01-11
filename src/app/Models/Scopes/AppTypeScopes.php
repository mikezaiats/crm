<?php

namespace App\Models\Scopes;

trait AppTypeScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeDisplayName($query, $display_name)
    {
        return $query->where('display_name', 'like', '%' . $display_name . '%');
    }

    public function scopeRegistrable($query)
    {
        return $query->whereIn('name', self::$registrable);
    }
}
