<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogRequestMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->headers->all();

        // get request id tp match with terminate
        $requestId = Str::uuid()->toString();

        $request->headers->set('x-request-id', $requestId);

        $requestHeaders = collect($header)->only(['user-agent', 'authorization', 'host', 'x-device-id', 'x-device-type'])?->toArray();

        Log::channel('api')->info("Request ID {$requestId}", [
            'requestPathInfo', $request->getPathInfo(),
            'requestMethod' => $request->getMethod(),
            'requestBody' => $request->getContent(),
            'requestHeaders' => $requestHeaders,
            'requestQuery' => $request->query(),
            'requestParams' => $request->all(),
            'requestIpAddress' => remote_ip_address(),
            'requestAppId' => auth()->user() ? auth()->user()->application_id : null,
        ]);

        return $next($request);
    }

    public function terminate($request, $response)
    {
        $header = $request->headers->all();

        $responseHeaders = collect($header)->only(['user-agent', 'authorization', 'host'])?->toArray();

        $requestId = $request->headers->get('x-request-id');

        if ($response->getStatusCode() < 400) {
            return;
        }

        $responseData = [
            'responsePathInfo', $request->getPathInfo(),
            'responseStatusCode' => $response->getStatusCode(),
            'responseHeaders' => $responseHeaders,
        ];

        // ignore response body for lookup endpoints
        if (!$request->is('*/lookup')) {
            $responseData['responseBody'] = json_decode($response->getContent(), true);
        }

        Log::channel('api')->error("Response ID {$requestId}", $responseData);
    }
}
