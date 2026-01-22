<?php

namespace App\Http\Components;

use App\Models\AppType;
use App\Models\Country;
use App\Rules\ValidEmail;
use App\Rules\UniquePhone;
use App\Models\AccountForm;
use App\Models\Application;
use App\Helpers\IngotHelper;
use App\Rules\StrongPassword;
use App\Models\ContactRequest;
use App\Rules\UnsignedInteger;
use App\Rules\ValidCombinedPhone;
use App\Traits\WithCaptchaSupport;
use App\Traits\WithCustomValidation;
use App\Traits\WithOtpSending;
use App\Models\ContactRequestSubject;
use Illuminate\Support\Facades\Cookie;
use App\Rules\AcceptedRegulationCountry;
use App\Repositories\Interfaces\CountryRepositoryInterface;

class AuthRegisterIndividual extends CountrySelect2Component
{
    use WithCaptchaSupport;
    use WithCustomValidation;
    use WithOtpSending;

    public $provider_id;

    public $provider;

    public $access_token;

    public $referral_value;

    public $referral;

    public $email;

    public $password;

    public $showPassword = true;

    public $token;

    public $countries;

    public $citizenships;

    public $currencies;

    public $app_type = 'individual';

    public $app_offer_scenario_group_id;

    public $parent_app_id;

    public $referral_type;

    public $app_offer_id;

    public $referral_value_id;

    public $receive_email_and_sms;

    public $cxd;

    public $country;

    public $citizenship;

    public $post_code;

    public $phone;

    public $first_name;

    public $last_name;

    public $phone_number;

    public $otp;

    public $hasOtp = false;

    public $validatedData;

    public $redirect;

    public $ingot_forms = [];

    public $group_ids;

    public $unclaimed_assets_policy;

    public $is_africa_entity = false;

    public $buttonLabel = 'register';

    public $otpChannels = [];

    public function rules()
    {
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        $rules = [
            'first_name' => [
                'required',
                'string',
                'alpha_spaces',
                'max:50',
            ],
            'last_name' => [
                'required',
                'string',
                'alpha_spaces',
                'max:50',
            ],
            'email' => [
                'required',
                'max:100',
                'email:rfc,spoof,filter',
                'unique:users,email,NULL,id,deleted_at,NULL',
                new ValidEmail(),
            ],
            'country' => [
                'required',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(appType: $this->app_type, token:$this->token),
            ],
            'citizenship' => [
                'required',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(appType: $this->app_type, token:$this->token),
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
            'receive_email_and_sms' => 'nullable|boolean',
            'referral' => 'nullable|integer|exists:referrals,id,deleted_at,NULL',
            'referral_value' => 'nullable|string|max:191',
            'referral_value_id' => 'nullable|string|max:191',
            'provider_id' => 'nullable|string',
            'provider' => 'nullable|string',
            'access_token' => 'nullable|string',
            'cxd' => 'nullable|string',
            'group_ids' => 'nullable',
        ];

        if ($this->showPassword) {
            $rules['password'] = [
                'required',
                'min:8',
                new StrongPassword(),
            ];
        } else {
            $rules['password'] = [
                'nullable',
            ];
        }

        if ($this->is_africa_entity) {
            $rules['unclaimed_assets_policy'] = [
                'required',
                'accepted',
            ];
        }

        $rules['captcha'] = $this->captchaRules();

        return $rules;
    }

    public function mount()
    {
        $request = request();

        $this->token = $request->token;

        $app_types = AppType::getData(new AppType())->pluck('name', 'id')->toArray();

        abort_if(!in_array($this->app_type, $app_types), 404);

        if ($request->hasAny(['cxd', 'bta'])) {
            $tag = $request->has('cxd') ? 'cxd' : 'bta';
            $this->cxd = $this->token = $tag.'='.$request->get($tag);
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
                    $this->parent_app_id = $referralData['parent_app_id'] ?? null;
                }
            }

            Cookie::queue('reg_referral', $this->token, 0);
        }

        $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId();

        $this->citizenships = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId();

        $countryId = null;
        $location = geo_location();

        if ($location && isset($location->id)) {
            $countryId = $location->id;

            if (isset($this->countries[$countryId])) {
                $this->country = $countryId;
                $this->post_code = $location->calling_code ?? null;

                $this->updated('country');
                $this->updatedCountry($countryId);
            }
        }

        if ($request->hasSession('email')) {
            $this->email = session()->get('email');
        }

        if ($request->hasSession('access_token')) {
            $this->access_token = session()->get('access_token');
        }

        if ($request->hasSession('provider')) {
            $this->provider = session()->get('provider');
        }

        if ($request->hasSession('provider_id')) {
            $this->provider_id = session()->get('provider_id');
        }

        $this->hasOtp = site_config('has_onboarding_otp') == 'true' && !$this->token;

        $this->is_africa_entity = site_current()?->iso == 'africa';

        if ($this->is_africa_entity) {
            $currentAffiliateId = site_current()?->id;

            $this->ingot_forms = AccountForm::query()
                ->translated()
                ->whereIn('key', ['unclaimed-assets-policy'])
                ->where(function ($query) use ($currentAffiliateId) {
                    $query->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $currentAffiliateId);
                })
                ->where(function ($query) use ($countryId) {
                    return $query->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) $countryId);
                })
                ->get()
                ->pluck('file', 'key')
                ->toArray();
        }
    }

    public function render()
    {
        return view('components.auth-register-individual');
    }

    private function stepOtp()
    {
        $result = $this->initializeOtpFlow(
            userData: $this->validatedData,
            otpChannels: $this->otpChannels
        );

        // No OTP channels configured - skip OTP
        if (!empty($result['skip_otp'])) {
            $this->register();

            return redirect()->route('dashboard', ['type' => $this->app_type]);
        }

        // Error occurred - show on form, don't redirect
        if (!$result['success'] && !empty($result['error_field'])) {
            $this->addError($result['error_field'], $result['error_message']);

            return;
        }

        return redirect()->route('otp-verify-register');
    }

    public function submit()
    {
        $validatedData = $this->validate();

        if (request()->hasCookie('ingot_utm_data')) {
            $validatedData['utm_data'] = utm_cookie_data();
        }

        $validatedData['app_type'] = $this->app_type;

        $this->validatedData = $validatedData;

        if (!$this->showPassword) {
            $this->addToContactRequests();
        } elseif ($this->hasOtp) {
            session()->put('user_register_step', $this->validatedData);

            return $this->stepOtp();
        } else {
            $this->register();
        }

        session()->put('skip_change_password', true);
    }

    private function register()
    {
        $userObj = Application::createUserApplication($this->validatedData, $this->app_type);
        if ($userObj) {
            auth()->loginUsingId($userObj->id);
        }

        return redirect()->route('dashboard', ['type' => $this->app_type]);
    }

    private function addToContactRequests()
    {
        $contactRequestSubjectID = ContactRequestSubject::query()
            ->where('subject', 'Add client to waiting list for registration availability')
            ->value('id');

        ContactRequest::query()->updateOrCreate([
            'contact_request_subject_id' => $contactRequestSubjectID,
            'email' => $this->email,
            'status' => '0',
        ], [
            'name' => $this->first_name ?? 'client',
            'phone' => $this->post_code.$this->phone,
            'contact_time' => null,
            'assigned_user_id' => null,
            'ip_address' => ip_address(),
        ]);

        session()->flash('status', __('content.notify_me_form_added'));
    }

    public function updatedCountry($countryId)
    {
        $this->post_code = Country::query()->where('id', $countryId)->value('phone_code');

        $this->otpChannels = Country::query()->where('id', $countryId)->value('otp_verification_channels');

        if (method_exists($this, 'updateRegisterLabel')) {
            $this->updateRegisterLabel($countryId);
        }
    }
}
