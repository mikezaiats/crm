<?php

namespace App\Models\Scopes;

trait WebhookLogScopes
{
    public function scopeWebhookLog($query, $name)
    {
        return $query->where('webhook_name', 'like', '%'.$name.'%');
    }

    public function scopeCreatedAtFrom($query, $url)
    {
        return $query->whereDate('created_at', '>=', $url);
    }

    public function scopeCreatedAtTo($query, $url)
    {
        return $query->whereDate('created_at', '<=', $url);
    }

    public function scopeUrl($query, $url)
    {
        return $query->where('webhook_url', 'like', '%'.$url.'%');
    }

    public function scopeResponse($query, $response)
    {
        return $query->where('response', 'like', '%'.$response.'%');
    }
}
