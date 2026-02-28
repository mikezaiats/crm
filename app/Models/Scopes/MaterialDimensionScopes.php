<?php

namespace App\Models\Scopes;

trait MaterialDimensionScopes
{
    public function scopeHeight($query, $height)
    {
        return $query->where('height', $height);
    }

    public function scopeWidth($query, $width)
    {
        return $query->where('width', $width);
    }
}
