<?php

namespace App\Http\Middleware;

use Closure;
use Http\Message\Cookie;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetUtmDataToCookieMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Extract UTM data from the request
        $utmData = $request->only([
            'utm_source', 'utm_medium', 'utm_campaign', 'utm_id',
            'utm_term', 'utm_content', 'referer'
        ]);

        // Check if UTM data from the request is empty
        if (blank($utmData)) {
            // Try to get UTM data from cookies
            $utmDataFromCookie = utm_cookie_data();

            if (!blank($utmDataFromCookie)) {
                // If UTM data exists in the cookie, proceed
                return $next($request);
            } else {
                // Retrieve UTM data from session if available
                $utmData = session()->only([
                    'utm_source', 'utm_medium', 'utm_campaign', 'utm_id',
                    'utm_term', 'utm_content', 'referer'
                ]);
            }
        }

        $utmData = array_filter($utmData);

        // If UTM data is still blank, continue without setting the cookie
        if (blank($utmData)) {
            return $next($request);
        }

        // Convert UTM data to query string format
        $cookieData = http_build_query($utmData);

        // Create and set a cookie with the UTM data for 90 days
        $cookie = cookie(
            'ingot_utm_data',
            $cookieData,
            now()->addMonths(12)->diffInMinutes()
        );

        // Proceed with the request and attach the cookie to the response
        $response = $next($request);
        $response->headers->setCookie($cookie);

        return $response;
    }
}
