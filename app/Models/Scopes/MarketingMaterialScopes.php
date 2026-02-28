<?php

namespace App\Models\Scopes;

trait MarketingMaterialScopes
{
    public function scopeCategory($query, $category)
    {
        return $query->where('material_category_id', $category);
    }

    public function scopeDimension($query, $dimension)
    {
        return $query->where('material_dimension_id', $dimension);
    }
}
