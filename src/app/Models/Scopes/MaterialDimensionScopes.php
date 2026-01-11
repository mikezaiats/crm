<?php

namespace App\Models\Scopes;

trait MaterialDimensionScopes
{
    public function scopeHeight($query, $height)
    {
        $query->where('height', $height);
    }

    public function scopeWidth($query, $width)
    {
        $query->where('width', $width);
    }
}
