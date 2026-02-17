<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Referral;
use App\Models\SocialAccount;
use App\Models\User;
use Exception;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirectToProvider($provider = null)
    {
        $drivers = array_keys(config('services'));

        abort_if(!in_array($provider, $drivers), 404, 'Provider not supported');

        return Socialite::driver($provider)
            ->with([
                'prompt' => 'login'
            ])
            ->redirect();
    }

    public function handleProviderCallback($provider = null)
    {
        $drivers = array_keys(config('services'));

        if (in_array($provider, $drivers)) {
            try {
                $provider_user = Socialite::driver($provider)->user();

                if ($provider_user->getName()) {
                    $name = $provider_user->getName() ?: $provider_user->getNickname() ?: 'User';

                    $name_parts = explode(' ', $name);
                    $referral_value['first_name'] = $name_parts[0];
                    if (count($name_parts) > 1) {
                        $referral_value['last_name'] = array_pop($name_parts);
                    }
                }

                if (!empty($provider_user->getId())) {
                    $referral_value['provider_id'] = $provider_user->getId();
                    $referral_value['provider'] = $provider;
                    $referral_value['referral'] = Referral::query()->where('ref_code', $provider)->value('id');
                }

                if (!empty($provider_user->getEmail())) {
                    if ($provider_user->token) {
                        $referral_value['access_token'] = $provider_user->token;
                        $referral_value['expires_at'] = $provider_user->expiresIn ?? 3600;
                    }
                    $referral_value['email'] = $provider_user->getEmail();

                    $user = User::query()->where('email', $referral_value['email'])->with([
                        'application.affiliateWebsite:id,name',
                        'restriction',
                    ])->first();

                    if ($user) {
                        // check if account can login into this website
                        if (!$user->application->canLoginByAffiliateWebsite()) {
                            // check where to redirect
                            $http = config('app.https_status') ? 'https' : 'http';
                            $url = $http . '://' . $user->application->affiliateWebsite->name;

                            return back()->with('info', trans('content.login_license_redirect_entity_note', ['url' => $url]));
                        }

                        // check if account disabled
                        if ($user->application->disabledApplication) {
                            return redirect()->route('login')->with('status', trans('auth.account_disabled'));
                        }

                        // check if account is restricted to login from this IP
                        $restriction = $user->restriction;
                        if (!$user->isIpAllowed($restriction) || ($restriction && !$user->isActionAllowed($restriction, 'login'))) {
                            return back()->with('status', trans('auth.action_not_allowed'));
                        }

                        // check if use has auth to this SM channel
                        SocialAccount::query()->updateOrCreate([
                            'user_id' => $user->id,
                            'provider' => $provider,
                        ], [
                            'provider_id' => $referral_value['provider_id'],
                            'access_token' => encrypt($referral_value['access_token']),
                            'expires_at' => now()->addSeconds($referral_value['expires_at']),
                        ]);

                        auth()->login($user);

                        // login and redirect to dashboard
                        return redirect()->route('dashboard');
                    }
                }

                // redirect to open account page if user not exists
                return redirect()->route('open-account', 'individual')->with($referral_value);
            } catch (Exception $e) {
                report_error(['table_name' => 'social_auth_google_callback'], $e);

                return redirect()->route('login');
            }
        } else {
            abort(404);
        }
    }
}
