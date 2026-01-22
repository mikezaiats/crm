<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPasswordExpiryMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $mobileMode = $request->session()->has('hasMobileToken');
        if ($mobileMode) {
            return $next($request);
        }

        if (!auth()->check()) {
            return $next($request);
        }

        $shouldSkip = session('skip_change_password', false);

        if ($shouldSkip) {
            return $next($request);
        }

        $user = auth()->user();

        if (!session()->has('password_expired')) {
            session()->put('password_expired', $user->isPasswordExpired());
        }

        if (session()->get('password_expired')) {
            return redirect()->route('password.change')->with('status', __('content.your_password_has_expired'));
        }

        return $next($request);
    }
}
