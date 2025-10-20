<?php

namespace App\Models\Scopes;

trait NewsroomScopes
{
    public function scopeArticleDate($query, $article_date)
    {
        return $query->whereDate('article_date', $article_date);
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', "%$title%");
    }
}
