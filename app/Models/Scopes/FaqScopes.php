<?php

namespace App\Models\Scopes;

trait FaqScopes
{
    public function scopeQuestion($query, $questions)
    {
        if (!is_array($questions)) {
            $questions = [$questions];
        }

        foreach ($questions as $question) {
            $query->where(function ($q) use ($question) {
                $q->where('question', 'like', '%' . $question . '%')
                    ->orWhereHas('translations', function ($q) use ($question) {
                        $q->where('field_name', 'question')->where('value', 'like', '%' . $question . '%');
                    });
            });
        }

        return $query;
    }

    public function scopeAffiliateWebsites($query, $websites)
    {
        return $query->where(function ($w) use ($websites) {
            foreach ($websites as $website) {
                if ($website === reset($websites)) {
                    $w->whereJsonContains('websites', $website);

                    continue;
                }
                $w->orWhereJsonContains('websites', $website);
            }
        });
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('faq_category_id', $category);
    }
}
