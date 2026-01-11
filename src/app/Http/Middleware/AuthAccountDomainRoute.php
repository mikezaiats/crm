<?php

namespace App\Http\Middleware;

use Closure;
use App\Helpers\IngotHelper;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthAccountDomainRoute
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->token) {
            $referralGroups = IngotHelper::detectReferralSource($request->token);

            if ($referralGroups
                && array_key_exists('redirect', $referralGroups) && $referralGroups['redirect'] == true
                && isset($referralGroups['redirect_url'])
            ) {
                return redirect()->to($referralGroups['redirect_url']);
            }
        }

        return $next($request);
    }
}
