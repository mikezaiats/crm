<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AppType;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Cookie;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showRegistrationForm($app_type = 'individual', $token = null)
    {
        abort_if(!in_array($app_type, AppType::getData(new AppType())->pluck('name')->toArray()), 404);

        // If token already in request (via URL), no redirect needed
        if (!empty($token) || request()->query()) {
            return view('templates.site.auth.open-' . $app_type . '-account');
        }

        $queryParams = [];
        $token = Cookie::get('reg_referral') ?? null;
        if (Cookie::hasQueued('reg_referral')) {
            $queued = Cookie::getQueuedCookies('reg_referral');
            $token = $queued[0]->getValue();
        }

        if (request()->hasCookie('ingot_utm_data')) {
            parse_str(Cookie::get('ingot_utm_data'), $utmParams);
            $queryParams = array_merge($queryParams, $utmParams);
        }

        if (!blank($token)) {
            $queryParams['token'] = urlencode($token);
        }

        // Redirect only once if you actually *add something new*
        if (!blank($queryParams)) {
            return redirect()->route('open-account', [
                'app_type' => $app_type,
                ...$queryParams
            ]);
        }

        return view('templates.site.auth.open-' . $app_type . '-account');
    }

    public function showCodeForm()
    {
        if (!session()->has('user_register_step')) {
            return redirect()->route('login');
        }

        return view('templates.site.auth.otp-verify-register');
    }
}
