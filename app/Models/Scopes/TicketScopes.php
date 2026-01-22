<?php

namespace App\Models\Scopes;

use App\Models\TicketRate;

trait TicketScopes
{
    public function scopeNumber($query, $number)
    {
        return $query->where('number', $number);
    }

    public function scopeCategory($query, $category)
    {
        return $query->where('subject_id', $category);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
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

    public function scopeRate($query, $rate_id)
    {
        if (array_key_exists($rate_id, TicketRate::$rates)) {
            return $query->whereHas('ticketRate', function ($ticket_rate) use ($rate_id) {
                $ticket_rate->where('rate', $rate_id);
            });
        } else {
            return $query->whereDoesntHave('ticketRate');
        }
    }

    public function scopeTag($query, $tag)
    {
        return $query->whereHas('userTicketTags', function ($t) use ($tag) {
            $t->whereIn('ticket_tag_id', $tag);
        });
    }

    public function scopeReOpened($query, $status)
    {
        return $query->whereHas('ticketLogs', function ($t) {
            $t->where('status', '5');
        });
    }
}
