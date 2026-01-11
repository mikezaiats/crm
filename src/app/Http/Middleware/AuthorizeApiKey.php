<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use App\Models\ApiKeyAccessEvent;
use Closure;
use Illuminate\Http\Request;

class AuthorizeApiKey
{
    public const AUTH_HEADER = 'Authorization';

    /**
     * Handle the incoming request
     *
     * @param  Request  $request
     * @param  Closure  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header(self::AUTH_HEADER);

        $apiKey = ApiKey::getByKey($header);

        if ($apiKey) {
            $this->logAccessEvent($request, $apiKey);

            return $next($request);
        }

        return response([
            'errors' => [[
                'message' => 'Unauthorized',
            ]],
        ], 401);
    }

    /**
     * Log an API key access event
     *
     * @param  Request  $request
     * @param  ApiKey  $apiKey
     */
    private function logAccessEvent(Request $request, ApiKey $apiKey)
    {
        ApiKeyAccessEvent::query()->create([
            'api_key_id' => $apiKey->id,
            'ip_address' => ip_address(),
            'url' => $request->fullUrl(),
            'request' => request()->all(),
        ]);
    }
}
