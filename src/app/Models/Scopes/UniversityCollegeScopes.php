<?php

namespace App\Models\Scopes;

trait UniversityCollegeScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }

    public function scopeUniversityName($query, $name)
    {
        return $query->whereHas('university', function ($query) use ($name) {
            $query->where('name', 'like', '%' . $name . '%');
        });
    }
}
