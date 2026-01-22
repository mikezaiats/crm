<?php

namespace App\Models\Scopes;

trait CronJobLogScopes
{
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeLast($query)
    {
        return $query->orderBy('id', 'desc')->first();
    }

    public function scopeLastCompleted($query)
    {
        return $query->completed()->last();
    }

    public function scopeLastFailed($query)
    {
        return $query->failed()->last();
    }

    public function scopeLastExecutionTime($query)
    {
        return $query->last()->execution_time;
    }

    public function scopeLastCompletedExecutionTime($query)
    {
        return $query->lastCompleted()->execution_time;
    }

    public function scopeLastFailedExecutionTime($query)
    {
        return $query->lastFailed()->execution_time;
    }

    public function scopeLastExecutionTimeDiff($query)
    {
        return $query->lastExecutionTime()->diffForHumans();
    }

    public function scopeLastCompletedExecutionTimeDiff($query)
    {
        return $query->lastCompletedExecutionTime()->diffForHumans();
    }

    public function scopeLastFailedExecutionTimeDiff($query)
    {
        return $query->lastFailedExecutionTime()->diffForHumans();
    }

    public function scopeLastExecutionTimeDiffInMinutes($query)
    {
        return $query->lastExecutionTime()->diffInMinutes();
    }

    public function scopeLastCompletedExecutionTimeDiffInMinutes($query)
    {
        return $query->lastCompletedExecutionTime()->diffInMinutes();
    }

    public function scopeSearchByPayload($query, $search)
    {
        return $query->where('payload', 'like', "%{$search}%");
    }

    public function scopeSearchByCommand($query, $search)
    {
        return $query->where('command', 'like', "%{$search}%");
    }

    public function scopeSearchByStatus($query, $search)
    {
        return $query->where('status', 'like', "%{$search}%");
    }
}
