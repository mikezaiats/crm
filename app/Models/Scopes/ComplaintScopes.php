<?php

namespace App\Models\Scopes;

use App\Models\ComplaintRate;

trait ComplaintScopes
{
    public function scopeNumber($query, $number)
    {
        return $query->where('number', $number);
    }

    public function scopeRate($query, $complaint_id)
    {
        if (array_key_exists($complaint_id, ComplaintRate::$rates)) {
            return $query->whereHas('complaintRate', function ($complaint_rate) use ($complaint_id) {
                $complaint_rate->where('rate', $complaint_id);
            });
        } else {
            return $query->whereDoesntHave('complaintRate');
        }
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('subject_id', $category);
    }

    public function scopeTag($query, $tag)
    {
        return $query->whereHas('userComplaintTags', function ($t) use ($tag) {
            $t->whereIn('complaint_tag_id', $tag);
        });
    }

    public function scopeReOpened($query, $status)
    {
        return $query->whereHas('complaintLogs', function ($t) {
            $t->where('status', '5');
        });
    }

    public function scopeFromDate($query, $date)
    {
        return $query->whereDate('created_at', '>=', $date);
    }

    public function scopeToDate($query, $date)
    {
        return $query->whereDate('created_at', '<=', $date);
    }

    public function scopeSortBy($query, $field, $direction)
    {
        return $query->orderBy($field ?? $this->primaryKey, $direction ?? 'desc');
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
