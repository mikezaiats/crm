<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait ActivityLogScopes
{
    public function scopeLogName($query, $log_name)
    {
        return $query->where('log_name', 'like', '%' . $log_name . '%');
    }

    public function scopeDescription($query, $description)
    {
        return $query->where('description', 'like', '%' . $description . '%');
    }

    public function scopeCauserType($query, $causer_type)
    {
        return $query->where('causer_type', 'like', '%' . $causer_type . '%');
    }

    public function scopeProperties($query, $properties)
    {
        return $query->where('properties', 'like', '%' . $properties . '%');
    }

    public function scopeFromDate($query, $from_date)
    {
        return $query->whereDate('created_at', '>=', $from_date);
    }

    public function scopeToDate($query, $to_date)
    {
        return $query->whereDate('created_at', '<=', $to_date);
    }

    public function scopeIpAddress($query, $ip)
    {
        return $query->where('ip_address', $ip);
    }

    public function scopeSubjectType($query, Model $subject)
    {
        return $query->where('subject_type', get_class($subject));
    }

    public function scopeSubjectId($query, $subject_id)
    {
        return $query->where('subject_id', $subject_id);
    }

    public function scopeCauserId($query, $id)
    {
        return $query->where('causer_id', $id);
    }

    public function scopeInLog(Builder $query, ...$logNames): Builder
    {
        if (is_array($logNames[0])) {
            $logNames = $logNames[0];
        }

        return $query->whereIn('log_name', $logNames);
    }

    public function scopeCausedBy(Builder $query, Model $causer): Builder
    {
        return $query
            ->where('causer_type', $causer->getMorphClass())
            ->where('causer_id', $causer->getKey());
    }

    public function scopeForEvent(Builder $query, string $event): Builder
    {
        return $query->where('event', $event);
    }

    public function scopeForSubject(Builder $query, Model $subject): Builder
    {
        return $query
            ->where('subject_type', $subject->getMorphClass())
            ->where('subject_id', $subject->getKey());
    }
}
