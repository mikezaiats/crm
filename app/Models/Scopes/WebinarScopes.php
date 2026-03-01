<?php

namespace App\Models\Scopes;

trait WebinarScopes
{
    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    public function scopeInfluencer($query, $name)
    {
        return $query->where('influencer_name', 'like', '%' . $name . '%');
    }

    public function scopeLanguage($query, $language_id)
    {
        return $query->whereHas('language', function ($w) use ($language_id) {
            $w->where('id', $language_id);
        });
    }

    public function scopeStartFrom($query, $date)
    {
        return $query->whereDate('start_time', '>=', $date);
    }

    public function scopeStartTo($query, $date)
    {
        return $query->whereDate('start_time', '<=', $date);
    }

    public function scopeAssignees($query, $assignee_ids)
    {
        return $query->whereHas('webinarAssignee', function ($w) use ($assignee_ids) {
            $w->whereHas('assignee', function ($a) use ($assignee_ids) {
                $a->whereIn('id', $assignee_ids);
            });
        });
    }

    public function scopeRegisteredUsers($query, $filter)
    {
        return $query->orderBy('webinar_users_count', $filter);
    }

    public function scopeStatus($query, $status)
    {
        if ($status === 'coming') {
            return $query->where('start_time', '>', now());
        } else {
            return $query->where('end_time', '<', now());
        }
    }

    public function scopeActive($query)
    {
        return $query->where('status', '1');
    }

    public function scopeBasedAffiliateWebsite($query, $affiliate_website = null)
    {
        if (!$affiliate_website) {
            $affiliate_website = site_current();
        }

        return $query->whereHas('entities', function ($e) use ($affiliate_website) {
            $e->where('entity_id', $affiliate_website->regulation_entity_id);
        });
    }
}
