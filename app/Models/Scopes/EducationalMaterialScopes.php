<?php

namespace App\Models\Scopes;

trait EducationalMaterialScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%'.$title.'%');
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('educational_material_category_id', $category);
    }
}
