<?php

namespace App\Http\Middleware;

use App\Helpers\CacheHelper;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserMobileDevicesMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $deviceToken = $request->header('x-device-id');
        $deviceType = $request->header('x-device-type');

        $user = auth()->guard('api')->user();

        if ($deviceToken && $deviceType && $user) {
            if (!in_array($deviceType, ['android', 'ios'])) {
                return $next($request);
            }

            if (str($deviceToken)->contains(['Unavailable', '00000000-0000-0000-0000-000000000000'])) {
                return $next($request);
            }

            $existing = resolve(CacheHelper::class)->remember(
                key: "mobile_device_{$user->id}_{$deviceToken}",
                callback: function () use ($user, $deviceToken, $deviceType) {
                    return $user->mobileDevices()
                        ->where('device_token', $deviceToken)
                        ->where('device_type', $deviceType)
                        ->exists();
                },
                tags: ['user_mobile_devices'],
                ttl: now()->addDay()
            );

            if (!$existing) {
                $user->mobileDevices()
                    ->updateOrCreate([
                        'device_token' => $deviceToken,
                    ], [
                        'device_type' => $deviceType,
                    ]);
            }
        }

        return $next($request);
    }

    private function isValidMobileToken(string $token): bool
    {
        $testingTokens = [
            '00000000-0000-0000-0000-000000000000',
        ];

        return !in_array($token, $testingTokens);
    }
}
