<?php

namespace App\Models\Scopes;

trait InstrumentScopes
{
    public function scopeName($query, $name)
    {
        return $query->where('name', 'like', '%'.$name.'%');
    }

    public function scopeSymbol($query, $symbol)
    {
        return $query->where('symbol', $symbol);
    }

    public function scopeProductCategoryId($query, $id)
    {
        return $query->where('product_category_id', $id);
    }
}
