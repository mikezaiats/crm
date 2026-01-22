<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Response;

class ThirdPartyLog extends Model
{
    use SoftDeletes;

    protected $connection = 'auditing';

    protected $casts = [
        'response' => 'array',
        'request_headers' => 'array',
        'request_body' => 'array',
    ];

    protected $perPage = 50;

    public function oauthClient(): BelongsTo
    {
        return $this->setConnection('mysql')
            ->belongsTo(OAuthClient::class, 'oauth_client_id');
    }

    public function getResponseCodeBadgeAttribute(): string
    {
        $statusCode = $this->response_code;

        $color = match (true) {
            $statusCode >= 200 && $statusCode < 300 => 'success',
            $statusCode >= 300 && $statusCode < 500 => 'warning',
            $statusCode >= 500 => 'danger',
            default => 'secondary',
        };

        $statusCodeTitle = Response::$statusTexts[$statusCode] ?? 'Unknown';

        return "<span data-title='tooltip' data-placement='top' data-original-title='$statusCodeTitle' class='badge badge-{$color}'>{$statusCode}</span>";
    }

    public function getMethodBadgeAttribute(): string
    {
        $method = $this->method;

        $color = match (true) {
            $method === 'GET' => 'success',
            $method === 'POST' => 'warning',
            $method === 'PUT' => 'info',
            $method === 'DELETE' => 'danger',
            default => 'secondary',
        };

        return "<span class='badge badge-{$color}'>{$method}</span>";
    }
}
