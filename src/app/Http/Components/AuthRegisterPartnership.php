<?php

namespace App\Http\Components;

use App\Models\AppType;
use App\Models\Country;
use App\Models\Currency;
use App\Models\AppWallet;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\ValidEmail;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Models\CompanyType;
use App\Helpers\IngotHelper;
use App\Rules\StrongPassword;
use App\Rules\UnsignedInteger;
use Illuminate\Validation\Rule;
use App\Rules\ValidCombinedPhone;
use App\Traits\WithCaptchaSupport;
use Illuminate\Support\Facades\Cookie;
use App\Rules\AcceptedRegulationCountry;

class AuthRegisterPartnership extends CountrySelect2Component
{
    use WithCaptchaSupport;

    public $provider_id;

    public $provider;

    public $website;

    public $company;

    public $additional_info;

    public $access_token;

    public $referral_value;

    public $referral;

    public $first_name;

    public $last_name;

    public $email;

    public $country;

    public $post_code;

    public $phone;

    public $password;

    public $wallet_currency;

    public $confirm2;

    public $isSiteWalletable;

    public $token;

    public $taxCountries;

    public $taxApplied;

    public $countries;

    public $citizenship;

    public $citizenships;

    public $currencies;

    public $app_type;

    public $app_offer_scenario_group_id;

    public $parent_app_id;

    public $birthdate;

    public $iso_country_code = null;

    public $referral_value_id;

    public $receive_email_and_sms;

    public $cxd;

    public $referral_type;

    public $app_offer_id;

    public $agent_app_types;

    public $agent_app_type;

    public $company_name;

    public $company_type_id;

    public $company_type;

    public $company_types;

    public $show_corporate_fields = false;

    public $other_company_type = false;

    public $country_of_registration;

    public $countries_of_registrations;

    public $confirm1;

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
            'birthdate' => 'required|date|date_format:Y-m-d|before:-18 years',
            'wallet_currency' => 'nullable|exists:currencies,id,deleted_at,NULL|' . Rule::requiredIf(function () {
                return $this->isSiteWalletable;
            }),
            'referral' => 'nullable|integer|exists:referrals,id,deleted_at,NULL',
            'referral_value' => 'nullable|string|max:191',
            'referral_value_id' => 'nullable|string|max:191',
            'provider_id' => 'nullable|string',
            'provider' => 'nullable|string',
            'access_token' => 'nullable|string',
            # for affilaite only
            'website' => 'nullable|url|max:191',
            'additional_info' => 'nullable|string|max:191',
            'company' => 'nullable|string|max:191',
            'agent_app_type' => 'nullable|' . Rule::requiredIf($this->app_type == AppType::AGENT) . '|in:' . implode(',', array_keys($this->agent_app_types)),
            # additions for corporate agent
            'company_name' => 'nullable|' . Rule::requiredIf($this->app_type == AppType::AGENT_CORPORATE),
            'company_type_id' => 'nullable|' . Rule::requiredIf($this->app_type == AppType::AGENT_CORPORATE),
            'company_type' => 'nullable|' . Rule::requiredIf($this->app_type == AppType::AGENT_CORPORATE && $this->company_type_id == $this->other_company_type),
            'country_of_registration' => 'nullable|exists:countries,id,deleted_at,NULL|' . Rule::requiredIf($this->app_type == AppType::AGENT_CORPORATE),
            # confirmation
            'receive_email_and_sms' => 'nullable|boolean',
            'confirm2' => 'nullable|' . Rule::requiredIf(function () {
                return $this->taxApplied;
            }),
            'cxd' => 'nullable|string',
            'group_ids' => 'nullable',
        ];

        $rules['captcha'] = $this->captchaRules();

        return $rules;
    }

    public function mount()
    {
        $request = request();

        $this->agent_app_types = AppType::getAppTypes([AppType::AGENT, AppType::AGENT_CORPORATE])->pluck('display_name', 'id')->toArray();

        if ($this->agent_app_types) {
            $this->agent_app_type = array_key_first($this->agent_app_types);
        }

        $this->token = $request->token;
        $this->app_type = $request->app_type;

        if ($request->hasAny(['cxd', 'bta'])) {
            $tag = $request->has('cxd') ? 'cxd' : 'bta';
            $this->cxd = $this->token = $tag . '=' . $request->get($tag);
        } elseif ($request->has('k')) {
            $this->token = $request->get('k');
        }

        if ($this->token) {
            $source = $request->get('source');
            $referralData = IngotHelper::detectReferralSource($this->token, $source);

            if ($referralData) {
                if (array_key_exists('referral_value', $referralData)) {
                    $this->referral_value = $referralData['referral_value'];
                }

                if (array_key_exists('referral_value_id', $referralData)) {
                    $this->referral_value_id = $referralData['referral_value_id'];
                }

                if (array_key_exists('app_offer_scenario_group_id', $referralData)) {
                    $this->app_offer_scenario_group_id = $referralData['app_offer_scenario_group_id'];
                    $this->parent_app_id = $referralData['parent_app_id'] ?? null;
                    $this->referral_type = $referralData['referral_type'] ?? null;
                    $this->referral = $referralData['referral_type'] ?? null;
                }

                if (array_key_exists('app_offer_id', $referralData)) {
                    $this->app_offer_id = $referralData['app_offer_id'];
                    $this->parent_app_id = $referralData['parent_app_id'] ?? null;
                    $this->referral_type = $referralData['referral_type'] ?? null;
                    $this->referral = $referralData['referral_type'] ?? null;
                }

                if (array_key_exists('referral', $referralData)) {
                    $this->referral = $referralData['referral'];
                    $this->group_ids = $referralData['group_ids'] ?? null;
                }

                if (array_key_exists('parent_app_id', $referralData)
                    && array_key_exists('referral_type', $referralData)
                    && $referralData['referral_type'] == 'agent') {
                    $this->parent_app_id = $referralData['parent_app_id'];
                }
            }

            Cookie::queue('reg_referral', $this->token, 0);
        }

        $isSiteWalletable = AppWallet::isSiteWalletable();
        if ($isSiteWalletable) {
            $this->isSiteWalletable = true;
            $this->currencies = Currency::getWalletableCurrenciesBasedWebsite();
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
    }

    public function render()
    {
        return view('components.auth-register-partnership');
    }

    public function submit()
    {
        $validatedData = $this->validate();

        if (request()->hasCookie('ingot_utm_data')) {
            $validatedData['utm_data'] = utm_cookie_data();
        }

        $validatedData['app_type'] = $this->app_type;

        $userObj = Application::createUserApplication($validatedData, $this->app_type);

        if ($userObj) {
            auth()->login($userObj);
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

    public function updatedAgentAppType()
    {
        // get agent app type
        $this->app_type = AppType::where('id', $this->agent_app_type)->pluck('name')->first();

        if ($this->app_type == AppType::AGENT_CORPORATE) {
            $this->show_corporate_fields = true;
            $this->company_types = CompanyType::getTranslatedContent(CompanyType::whereJsonContains('websites', (string) site_current()->id)->get(), session('locale'))
                ->pluck('type', 'id')
                ->toArray();

            $this->countries_of_registrations = Country::getCountries()->pluck('name', 'id')->toArray();
        } else {
            $this->show_corporate_fields = false;
        }
    }

    public function updatedCompanyTypeId($company_type_id)
    {
        $company_type = CompanyType::find($company_type_id);
        if ($company_type?->key == 'other') {
            $this->other_company_type = true;
        } else {
            $this->other_company_type = false;
        }
    }
}
