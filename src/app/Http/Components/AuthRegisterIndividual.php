<?php

namespace App\Http\Components;

use Exception;
use App\Models\User;
use App\Models\AppType;
use App\Models\Country;
use App\Rules\ValidEmail;
use App\Rules\UniquePhone;
use App\Models\AccountForm;
use App\Models\Application;
use App\Helpers\IngotHelper;
use App\Services\OtpService;
use App\Rules\StrongPassword;
use App\Models\ContactRequest;
use App\Rules\UnsignedInteger;
use App\Services\TwilioService;
use Illuminate\Validation\Rule;
use App\Rules\ValidCombinedPhone;
use App\Mail\VerificationCodeMail;
use App\Traits\WithCaptchaSupport;
use App\Traits\WithCustomValidation;
use Illuminate\Support\Facades\Mail;
use App\Models\ContactRequestSubject;
use Illuminate\Support\Facades\Cookie;
use App\Rules\AcceptedRegulationCountry;
use Illuminate\Database\Eloquent\Builder;
use App\Repositories\Interfaces\CountryRepositoryInterface;

class AuthRegisterIndividual extends CountrySelect2Component
{
    use WithCaptchaSupport;
    use WithCustomValidation;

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

    public $is_referred = false;

    public function rules()
    {
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        $rules = [
            'first_name' => [
                'nullable',
                'string',
                'alpha_spaces',
                'max:50',
                Rule::requiredIf(function () {
                    return $this->is_referred;
                }),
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

                if (array_key_exists('referral_type', $referralData) && in_array($referralData['referral_type'], ['agent', 'referral', 'agent-corporate'])) {
                    $this->is_referred = true;
                }
            }

            Cookie::queue('reg_referral', $this->token, 0);
        }

        $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId();

        $this->citizenships = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId();

        $countryId = null;
        $location = location();
        if ($location && array_key_exists('id', $location)) {
            $countryId = $location['id'];
            if (array_key_exists($countryId, $this->countries)) {
                $this->country = $countryId;
                $this->post_code = $location['phone_code'];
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
            ->whereIn('key', [
                'unclaimed-assets-policy'
            ])
            ->where(function (Builder $query) use ($currentAffiliateId) {
                $query->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $currentAffiliateId);
            })
            ->where(function (Builder $query) use ($countryId) {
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

            $twilioService = new TwilioService();

            $phone_number = $validatedData['post_code'].$validatedData['phone'];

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

        if (method_exists($this, 'updateRegisterLabel')) {
            $this->updateRegisterLabel($countryId);
        }
    }
}
