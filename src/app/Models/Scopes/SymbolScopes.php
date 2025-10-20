<?php

namespace App\Models\Scopes;

trait SymbolScopes
{
    public function scopeSecurity($query, $security_id)
    {
        return $query->whereHas('symbolGroup', function ($query) use ($security_id) {
            $query->whereRelation('security', 'security_id', $security_id);
        });
    }

    public function scopeBasedSymbolGroup($query, $symbol_group_id)
    {
        return $query->whereRelation('symbolGroup', 'id', $symbol_group_id);
    }

    public function scopeName($query, $name)
    {
        return $query->where('name', 'LIKE', '%' . trim($name) . '%');
    }
}
