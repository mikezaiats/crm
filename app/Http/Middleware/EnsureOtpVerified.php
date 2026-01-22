<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureOtpVerified
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        // Check if the OTP verification flag is set in the session
        if (!session()->has('otp_verified')) {
            $user_confirmed_devices = auth()->user()->twoFactorDevices()->confirmed(true)->get()->count() > 0;
            if ($user_confirmed_devices) {
                return redirect()->route('otp-verify-login', [
                    'method' => auth()->user()->twoFactorDevices()->primary()->first()->type,
                ]);
            }
        }

        return $next($request);
    }
}
