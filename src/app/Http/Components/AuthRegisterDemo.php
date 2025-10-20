<?php

namespace App\Http\Components;

use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use App\Models\AppType;
use App\Models\Country;
use App\Models\MtGroup;
use App\Rules\ValidEmail;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Helpers\IngotHelper;
use App\Services\OtpService;
use App\Rules\StrongPassword;
use App\Rules\UnsignedInteger;
use App\Models\TradingPlatform;
use App\Services\TwilioService;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use App\Rules\ValidCombinedPhone;
use App\Mail\VerificationCodeMail;
use App\Traits\WithCaptchaSupport;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cookie;
use App\Rules\AcceptedRegulationCountry;

class AuthRegisterDemo extends CountrySelect2Component
{
    use WithCaptchaSupport;

    public $provider_id;

    public $provider;

    public $access_token;

    public $referral_value;

    public $referral;

    public $first_name;

    public $last_name;

    public $email;

    public $phone;

    public $password;

    public $confirm1;

    public $confirm2;

    public $group;

    public $balance;

    public $trading_platform;

    public $leverage;

    public $token;

    public $taxCountries;

    public $taxApplied;

    public $countries;

    public $wallet_currency;

    public $citizenship;

    public $citizenships;

    public $balances;

    public $platforms;

    public $groups;

    public $leverages;

    public $referral_type;

    public $app_type = 'demo';

    public $app_offer_scenario_group_id;

    public $parent_app_id;

    public $app_offer_id;

    public $referral_value_id;

    public $receive_email_and_sms;

    public $userObj;

    public mixed $iso_country_code = null;

    public $country;

    public $cxd;

    public $phone_number;

    public $otp;

    public $hasOtp = false;

    public $validatedData;

    public $post_code;

    public $confirm3;

    public $group_ids;

    public function rules()
    {
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        $rules = [
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => [
                'required',
                'max:100',
                'email:rfc,spoof,filter',
                'unique:users,email,NULL,id,deleted_at,NULL',
                new ValidEmail()
            ],
            'country' => [
                'required',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(appType:$this->app_type, token:$this->token)
            ],
            'citizenship' => [
                'nullable',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(appType:$this->app_type, token:$this->token)
            ],
            'post_code' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{1,5}$/',
            ],
            'phone' => [
                'required',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new UniquePhone($userPhone),
                new ValidCombinedPhone($this->post_code)
            ],
            'password' => ['required', 'min:8', new StrongPassword()],
            'receive_email_and_sms' => 'nullable|boolean',
            'confirm1' => 'required|accepted',
            'confirm2' => 'nullable|required_if:country,' . implode(',', (array) $this->taxCountries),
            'confirm3' => 'nullable||required_if:country,' . implode(',', (array) $this->taxCountries),
            'referral' => 'nullable|integer|exists:referrals,id,deleted_at,NULL',
            'referral_value' => 'nullable|string|max:191',
            'referral_value_id' => 'nullable|string|max:191',
            'provider_id' => 'nullable|string',
            'provider' => 'nullable|string',
            'access_token' => 'nullable|string',
            'balance' => 'required|in:' . implode(',', (array) $this->balances),
            'group' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'trading_platform' => 'required|exists:trading_platforms,id,deleted_at,NULL',
            'leverage' => [
                'nullable',
                'in:' . implode(',', (array) $this->leverages),
                Rule::requiredIf(function () {
                    return count((array) $this->leverages) > 0;
                }),
            ],
            'cxd' => 'nullable|string',
            'group_ids' => 'nullable',
        ];

        $rules['captcha'] = $this->captchaRules();

        return $rules;
    }

    public function mount()
    {
        $request = request();

        $this->token = request()->token;

        $app_types = AppType::getData(new AppType())->pluck('name', 'id')->toArray();

        abort_if(!in_array($this->app_type, $app_types), 404);

        if ($request->hasAny(['cxd', 'bta'])) {
            $tag = $request->has('cxd') ? 'cxd' : 'bta';
            $this->cxd = $this->token = $tag . '=' . $request->get($tag);
        } elseif ($request->has('k')) {
            $this->token = $request->get('k');
        }

        if ($this->token) {
            $source = $request->get('source');
            $referralData = IngotHelper::detectReferralSource($this->token, $source);

            if ($referralData && array_key_exists('referral_value', $referralData)) {
                $this->referral_value = $referralData['referral_value'];
            }

            if ($referralData && array_key_exists('referral_value_id', $referralData)) {
                $this->referral_value_id = $referralData['referral_value_id'];
            }

            if ($referralData && array_key_exists('referral', $referralData)) {
                $this->referral = $referralData['referral'];
                $this->group_ids = $referralData['group_ids'] ?? null;
            }

            if ($referralData && array_key_exists('referral_type', $referralData)) {
                $this->referral_type = $referralData['referral_type'];
            }

            if ($this->referral_type == 'agent') {
                $referralGroups = IngotHelper::decryptReferralToken($this->token);
                $this->parent_app_id = $referralData['parent_app_id'];

                if (is_array($referralGroups) && in_array('group_ids', array_keys($referralGroups))) {
                    $groupIds = $referralGroups['group_ids'];

                    $this->platforms = TradingPlatform::query()->whereHas('mtGroups', function ($t) use ($groupIds) {
                        $t->whereIn('id', $groupIds);
                    })->get();
                }
            }

            if ($referralData && array_key_exists('app_offer_scenario_group_id', $referralData)) {
                $this->app_offer_scenario_group_id = $referralData['app_offer_scenario_group_id'];
                $this->parent_app_id = $referralData['parent_app_id'];
                $this->referral_type = $referralData['referral_type'];
            }

            if ($referralData && array_key_exists('app_offer_id', $referralData)) {
                $this->app_offer_id = $referralData['app_offer_id'];
                $this->parent_app_id = $referralData['parent_app_id'];
                $this->referral_type = $referralData['referral_type'];
            }

            Cookie::queue('reg_referral', $this->token, 0);
        }

        if (!$this->platforms) {
            $this->platforms = TradingPlatform::getData(new TradingPlatform());
        }

        $this->taxCountries = Country::query()->whereIn('country_code', Country::$tax_countries)->pluck('id')->toArray();

        $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId();

        $this->citizenships = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId();

        $location = location();
        if ($location && array_key_exists('id', $location)) {
            $countryId = $location['id'];
            if (array_key_exists($countryId, $this->countries)) {
                $this->country = $countryId;
                $this->post_code = $location['phone_code'];
                $this->iso_country_code = $location['iso_country_code'];
            }

            if (in_array($countryId, $this->taxCountries)) {
                $this->taxApplied = true;
            }
        }

        if (!empty($this->currencies) && !empty($this->iso_country_code)) {
            $currency = $this->currencies->where('code', '=', $this->iso_country_code);
            $this->wallet_currency = !$currency->isEmpty()
            ? $currency->first()->id
            : $this->currencies->where('code', '=', 'USD')->first()?->id;
        }

        $this->updatedTradingPlatform($this->platforms->last()?->id);

        $this->hasOtp = site_config('has_onboarding_otp') == 'true' && !$this->token;
    }

    public function render()
    {
        return view('components.auth-register-demo');
    }

    public function submit()
    {
        $validatedData = $this->validate();

        if (request()->hasCookie('ingot_utm_data')) {
            $validatedData['utm_data'] = utm_cookie_data();
        }

        $validatedData['app_type'] = $this->app_type;

        $this->validatedData = $validatedData;

        if ($this->hasOtp) {
            session()->put('user_register_step', $this->validatedData);

            $twilioService = new TwilioService();

            $phone_number = $validatedData['post_code'] . $validatedData['phone'];

            $isValidAndOtpSent = $twilioService->sendVerificationCode($phone_number);
            $smsFailed = false;

            if (!$isValidAndOtpSent['status'] && blank($isValidAndOtpSent['data'])) {
                $this->addError('phone', trans('validation.invalid', ['attribute' => 'phone']));
            } elseif (!$isValidAndOtpSent['status'] && !blank($isValidAndOtpSent['data'])) {
                // try to send by email
                $smsFailed = true;

                try {
                    $code = resolve(OtpService::class)->generateOtp($this->email);

                    Mail::to($this->email)
                        ->locale(locale())->send(new VerificationCodeMail(
                            code: $code,
                            userName: $this->first_name,
                            lang: locale()
                        ));
                } catch (Exception $e) {
                    $this->addError('phone', trans('validation.invalid', ['attribute' => 'phone']));
                }
            }

            // add sms failed status to user_register_step session
            session()->put('user_register_step.sms_failed', $smsFailed);

            return redirect()->route('otp-verify-register');
        } else {
            $this->register();
        }
    }

    public function register()
    {
        $userObj = Application::createUserApplication($this->validatedData, $this->app_type);
        if ($userObj) {
            auth()->loginUsingId($userObj->id);
        }

        return redirect()->route('dashboard', ['type' => $this->app_type]);
    }

    public function updatedCountry($selectedCountry)
    {
        if (in_array($selectedCountry, $this->taxCountries)) {
            $this->taxApplied = true;
        } else {
            $this->taxApplied = false;
        }

        $this->post_code = Country::query()->where('id', $selectedCountry)->pluck('phone_code')->first();
    }

    public function updatedTradingPlatform($selectedPlatform)
    {
        $groups = [];

        $this->trading_platform = $selectedPlatform;

        if ($selectedPlatform) {
            $affiliateWebsiteId = AffiliateWebsite::query()->where('name', request()->getHost())->value('id');

            // get demo group for agent if exists
            if ($this->parent_app_id) {
                $parent_app_id = $this->parent_app_id;

                $groups = MtGroup::query()->where([
                    'trading_platform_id' => $selectedPlatform,
                    'account_type' => 'demo',
                ])->whereHas('mtAccount', function ($q) use ($parent_app_id) {
                    $q->where('application_id', $parent_app_id);
                })->get();
            }

            // if agent dont not have groups, get retain groups
            if (!$groups) {
                $groups = MtGroup::query()->where([
                    'trading_platform_id' => $selectedPlatform,
                    'account_type' => 'demo',
                    'mt_account_id' => null,
                ])->whereHas('currency', function ($c) {
                    $c->where('code', 'USD');
                })->whereHas('offerAccountType', function ($s) use ($affiliateWebsiteId) {
                    $s->where('affiliate_website_id', $affiliateWebsiteId)->where(function ($r) {
                        $r->whereJsonContains('authorized_regions', (string) $this->country)->orWhereJsonContains('authorized_regions', ['all']);
                    });
                })->get();
            }

            $this->groups = $groups->pluck('display_name', 'id')->toArray();

            $this->updatedGroup($groups->where('default_on_register', true)->pluck('name')->first());
        }
    }

    public function updatedGroup($selectedGroup)
    {
        $leverages = [];

        $this->group = $selectedGroup;

        $mtGroup = MtGroup::query()->where('id', $selectedGroup)->where('account_type', 'demo')->first();

        if ($leveragesList = $mtGroup?->leverages) {
            foreach ($leveragesList as $leverage) {
                $leverages[] = $leverage;
            }
        }

        $this->balances = $mtGroup?->balances;
        $this->leverages = $leverages;
        $this->balance = $mtGroup?->default_balance;
        $this->leverage = $mtGroup?->default_leverage;
    }
}
