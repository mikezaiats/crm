<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class LogHttpErrorResponseMiddleware
{
    /**
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        if ($response->getStatusCode() < 400) {
            return;
        }

        report_error([
            'error' => "HTTP {$response->getStatusCode()} {$request->method()} {$request->getPathInfo()}",
            'debug' => [
                'status_code' => $response->getStatusCode(),
                'http_method' => $request->method(),
                'response_body' => $this->extractResponseBody($response),
            ],
        ]);
    }

    private function extractResponseBody(Response $response): string|array
    {
        $content = $response->getContent();
        $contentType = $response->headers->get('Content-Type', '');

        if (str_contains($contentType, 'application/json')) {
            return json_decode($content, true) ?? $content;
        }

        // For HTML responses, remove scripts/styles then strip tags for a clean summary
        $text = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#si', '', $content);
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text);

        return Str::limit(trim($text), 500);
    }
}
