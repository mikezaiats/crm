<?php

namespace App\Models\Scopes;

trait GlossaryTermScopes
{
    public function scopeTerm($query, $term)
    {
        return $query->where('term', 'like', '%' . $term . '%');
    }

    public function scopeDefinition($query, $definition)
    {
        return $query->where('definition', 'like', '%' . $definition . '%');
    }
}
