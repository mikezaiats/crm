<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use App\Models\AppType;
use App\Models\Country;
use App\Models\Seminar;
use App\Models\Webinar;
use App\Mail\LeadAssign;
use App\Models\Currency;
use App\Models\Language;
use App\Models\Referral;
use App\Rules\ValidEmail;
use App\Models\University;
use App\Rules\UniquePhone;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\SeminarUser;
use Illuminate\Support\Str;
use App\Helpers\IngotHelper;
use App\Models\CampaignLead;
use Illuminate\Http\Request;
use App\Rules\StrongPassword;
use App\Models\UniversityLead;
use App\Rules\UnsignedInteger;
use App\Models\ProductCategory;
use App\Services\TwilioService;
use Illuminate\Validation\Rule;
use App\Models\AffiliateWebsite;
use App\Models\RegistrationToken;
use App\Models\UniversityCollege;
use App\Rules\ValidCombinedPhone;
use App\Helpers\SiteLicenseHelper;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\AffiliateWebsiteConfig;
use App\Models\AppRelationCountryAssign;
use App\Mail\SeminarRegisterConfirmation;
use Illuminate\Support\Facades\Validator;
use Propaganistas\LaravelPhone\Rules\Phone;
use App\Mail\UniversityLeadConfirmationMail;
use App\Rules\AcceptedRegulationCountryExternal;
use App\Models\AffiliateWebsiteTranslatableConfig;
use App\Models\InternalEvent;
use App\Repositories\Interfaces\CountryRepositoryInterface;

class IngotApiController extends Controller
{
    private $siteUrl;

    public function __construct()
    {
        $this->siteUrl = AffiliateWebsite::getDefaultAffiliateWebsiteName();
    }

    public function createApplication(Request $request)
    {
        $userPhone = convert_to_e164_with_hyphen($request->phone, $request->post_code);
        $host = $request->host ?? $this->siteUrl;
        $entityCode = $request->entity_code ?? null;
        $lang = $request->lang ?? 'en';
        $token = $request->token ?? null;

        App::setLocale($lang);

        $accountType = $request->get('account_type', 'individual');

        $availableAppTypes = AppType::query()->registrable()->pluck('name')->toArray();

        $validator = Validator::make($request->all(), [
            'first_name' => ['nullable', 'string', 'alpha_spaces', 'max:50'],
            'last_name' => ['nullable', 'string', 'alpha_spaces', 'max:50'],
            'email' => [
                'required',
                'max:100',
                'email:rfc,spoof,filter',
                'unique:users,email,NULL,id,deleted_at,NULL',
                new ValidEmail(),
            ],
            'country' => [
                'required',
                'exists:countries,country_code,deleted_at,NULL',
                'size:2',
                new AcceptedRegulationCountryExternal(entityCode:$entityCode, token:$token)
            ],
            'citizenship' => ['nullable', 'exists:countries,country_code,deleted_at,NULL', 'size:2'],
            'post_code' => ['required', 'string', 'regex:/^\+?[0-9]{1,5}$/'],
            'phone' => [
                'required',
                'string',
                'between:8,11',
                new UniquePhone($userPhone),
                new UnsignedInteger(),
                new ValidCombinedPhone($request->post_code),
            ],
            'password' => ['nullable', 'min:8', new StrongPassword()],
            'account_type' => ['nullable', 'string', Rule::in($availableAppTypes)],
            'host' => ['nullable', 'string', 'max:191'],
            'entity_code' => ['nullable', 'string', 'exists:affiliate_websites,iso,deleted_at,NULL'],
            'lang' => ['nullable'],
            'balance' => ['nullable'],
            'trading_platform' => ['nullable'],
            'group' => ['nullable'],
            'leverage' => ['nullable'],
            'group_ids' => ['nullable', 'string', 'max:191'],
            'has_sms_otp' => ['nullable', 'boolean'],
            'receive_email_and_sms' => ['nullable', 'boolean'],
            'campaign_name' => ['nullable', 'string', 'max:191'],
            'referral_value' => ['nullable', 'max:191'],
            'referral' => ['nullable', 'max:191'],
            'token' => ['nullable', 'string', 'max:191'],
            'utm_data' => ['nullable', 'string'],
            'cxd' => ['nullable', 'string', 'max:191'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data found when processing input.',
                'data' => $validator->messages(),
            ]);
        }

        $validated = $validator->validated();
        $hasWallet = true;

        // Resolve affiliate host or site
        if ($host || $entityCode) {
            if ($entityCode) {
                $affiliate = AffiliateWebsite::query()->where('iso', $entityCode)->first();
                $host = $affiliate?->name;
                $isAffiliate = (bool) $host;
            } else {
                $host = str_ireplace(['http://', 'https://'], '', $host);
                $isAffiliate = AffiliateWebsite::query()
                    ->where(function ($query) use ($host) {
                        $query->where('name', $host)
                              ->orWhereJsonContains('aliases', $host);
                    })->exists();
            }

            if ($isAffiliate) {
                $walletEnabled = site_config('ingot_wallet', $host);
                $hasWallet = ($walletEnabled && $walletEnabled !== 'no');
            }
        }

        // Override token if UTM source is present
        if ($request->has('utm_source')) {
            $token = $request->get('utm_source');
        }

        if ($request->has('cxd') && !empty($request->get('cxd'))) {
            $token = 'cxd=' .$request->get('cxd');
        }

        // Detect referral
        $referralData = IngotHelper::detectReferralSource($token, $request->get('source'));
        if ($referralData) {
            $validated = array_merge($validated, array_filter([
                'referral_value' => $referralData['referral_value'] ?? null,
                'referral_value_id' => $referralData['referral_value_id'] ?? null,
                'referral' => $referralData['referral'] ?? null,
            ]));
        }

        // Country and citizenship resolution
        if ($countryId = Country::query()->where('country_code', $request->country)->value('id')) {
            $validated['country'] = $countryId;
        }

        if ($request->has('citizenship')) {
            if ($citizenshipId = Country::query()->where('country_code', $request->citizenship)->value('id')) {
                $validated['citizenship'] = $citizenshipId;
            }
        }

        // Assign default wallet currency
        if ($hasWallet && $accountType !== 'demo') {
            if ($walletCurrencyId = Currency::query()->where('code', 'USD')->value('id')) {
                $validated['wallet_currency'] = $walletCurrencyId;
            }
        }

        $validated['host'] = $host;
        $validated['lang'] = $lang;

        try {
            $user = Application::createUserApplication($validated, $accountType);

            if (!$user) {
                throw new Exception('Failed to create user application.');
            }

            $token = generate_unique_token();

            if ($request->get('has_sms_otp')) {
                $twilioService = new TwilioService();
                $otpStatus = $twilioService->sendVerificationCode($userPhone);

                if (!$otpStatus['status']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to send OTP.',
                        'data' => ['phone' => $otpStatus['data']['message'] ?? 'Invalid phone number'],
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'User created. OTP verification required.',
                    'data' => [
                        'otp_required' => true,
                        'user_id' => $user->id,
                    ],
                ]);
            }

            RegistrationToken::query()->create([
                'user_id' => $user->id,
                'token' => $token,
            ]);

            $redirectUrl = http_host_name($host) . route('verify-external-token', [
                'token' => $token,
                'type' => $accountType,
            ], false);

            return response()->json([
                'success' => true,
                'message' => 'User created successfully.',
                'data' => [
                    'application_id' => $user->application_id,
                    'redirect_url' => $redirectUrl,
                ],
            ]);
        } catch (Exception $e) {
            report_error(['table_name' => 'ingot_api_create_user'], $e);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the request.',
                'data' => ['error' => $e->getMessage()],
            ]);
        }
    }

    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id,deleted_at,NULL',
            'otp' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'invalid data found when processing input',
                'errors' => $validator->messages(),
            ], 400);
        }

        $user = User::query()->where('id', $request->user_id)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid user',
            ], 404);
        }

        $phone_number = convert_to_e164($user->phone);

        $twilioService = new TwilioService();
        $verificationResult = $twilioService->verifyVerificationCode($request->otp, $phone_number);

        if ($verificationResult) {
            $user->verified = '1';
            $user->save();

            $token = generate_unique_token();

            RegistrationToken::query()->create([
                'user_id' => $user->id,
                'token' => $token
            ]);

            $redirectUrl = http_host_name($user->application->affiliateWebsite->name) . route('verify-external-token', [
                'token' => $token,
                'type' => $user->application->appType->name,
            ], false);

            return response()->json([
                'success' => true,
                'message' => 'User Verified successfully',
                'data' => [
                    'application_id' => $user->application_id,
                    'redirect_url' => $redirectUrl,
                ],
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => trans('validation.invalid_otp'),
            ], 400);
        }
    }

    // create a new lead from an external landing page
    public function createCampaignLead(Request $request)
    {
        $response = $leadData = [];

        App::setLocale($request->lang ?? 'en');

        // append country code as defined in our system
        if (isset($request->country_id)) {
            $country = Country::query()->where('id', $request->country_id)->first();
        } else {
            $country = Country::query()->where('country_code', $request->country)->first();
        }

        $phone = $request->get('post_code') . '' . $request->get('phone');
        $request->merge(['phone_number' => $phone]);

        $validator = Validator::make($request->all(), [
            'campaign_name' => [
                'required',
                'string'
            ],
            'email' => [
                'required',
                'max:191',
                'email',
                Rule::unique(CampaignLead::class, 'email')->where('campaign_name', $request->get('campaign_name'))
            ],
            'first_name' => [
                'required',
                'string',
                'alpha_spaces',
                'max:50'
            ],
            'last_name' => [
                'required',
                'string',
                'alpha_spaces',
                'max:50'
            ],
            'birthdate' => [
                'nullable',
                'date',
            ],
            'country_id' => [
                'required_without:country',
                'exists:countries,id,deleted_at,NULL'
            ],
            'country' => [
                'required_without:country_id',
                'exists:countries,country_code,deleted_at,NULL'
            ],
            'message' => [
                'nullable'
            ],
            'ip_address' => [
                'nullable',
                'string',
                'max:191'
            ],
            'affiliate_website_id' => [
                'nullable',
                'numeric'
            ],
            'account_manager' => [
                'nullable',
                'numeric'
            ],
            'host' => [
                'nullable'
            ],
            'receive_email_and_sms' => [
                'nullable',
                'boolean'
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
                new UniquePhone($phone)
            ],
            'phone_number' => (new Phone())->country([$country?->country_code]),
            'utm_data' => 'nullable|string',
        ]);

        $validator->after(function (\Illuminate\Validation\Validator $validator) {
            $errors = $validator->errors()->get('phone_number');
            if (count($errors) > 0) {
                foreach ($errors as $error) {
                    $validator->errors()->add('phone', $error);
                }
            }
        });

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ];
        } else {
            // append country code as defined in our system

            if (isset($request->country_id)) {
                $countryId = $request->country_id;
            } else {
                $countryId = $country?->id;
            }

            if ($countryId) {
                $request->merge(['country' => $countryId]);
            }

            $ip_address = $request->ip();
            if ($request->ip_address) {
                $ip_address = $request->ip_address;
            }
            $request->merge(['ip_address' => $ip_address]);

            $leadData = $request->toArray();

            // Get Affiliate WebSite Id
            $host = $request->host ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();

            $affiliate_website = AffiliateWebsite::query()->where(function ($s) use ($host) {
                $s->where('name', $host)->orWhereJsonContains('aliases', $host);
            })->first();

            $affiliate_website_id = $affiliate_website->id;

            $entity_id = $affiliate_website->regulation_entity_id;

            $leadData['affiliate_website_id'] = $affiliate_website_id;

            // check if the lead email is already assigned to an account manager
            $campaign_lead = CampaignLead::query()->where('email', $request->email)->first();

            if ($campaign_lead) {
                // The lead exists → use the assigned account manager
                $nextUserAssigned = $campaign_lead->account_manager;
            } else {
                // new lead, assign to the next account manager
                if ($entity_id || $countryId || ($leadData['utm_data'] ?? null)) {
                    $utm_data = $leadData['utm_data'] ?? [];
                    $leadSource = $utm_data['utm_source'] ?? null;

                    // Base query ensuring valid application_ids
                    $baseQuery = AppRelationCountryAssign::query()
                        ->whereNotNull('application_ids')
                        ->where('application_ids', '!=', '[]')
                        ->where('application_ids', '!=', '');

                    $appRelationCountry = null;

                    if (!empty($leadSource)) {
                        $referral = Referral::query()
                            ->where('name', $leadSource)
                            ->first();
                        if ($referral) {
                            $appRelationCountry = $baseQuery
                                ->whereJsonContains('referral_ids', (string) $referral->id)
                                ->pluck('application_ids')
                                ->first();
                        }
                    }

                    if (!$appRelationCountry) {
                        $appRelationCountry = $baseQuery
                            ->when($countryId && $entity_id, function ($q) use ($countryId, $entity_id) {
                                $q->whereJsonContains('country_ids', (string) $countryId)
                                    ->whereJsonContains('entities', (string) $entity_id);
                            })
                            ->when($countryId && !$entity_id, function ($q) use ($countryId) {
                                $q->whereJsonContains('country_ids', (string) $countryId);
                            })
                            ->when($entity_id && !$countryId, function ($q) use ($entity_id) {
                                $q->whereJsonContains('entities', (string) $entity_id);
                            })
                            ->pluck('application_ids')
                            ->first();
                    }
                    if (is_string($appRelationCountry)) {
                        $appRelationCountry = json_decode($appRelationCountry, true) ?: [];
                    } elseif (!is_array($appRelationCountry)) {
                        $appRelationCountry = [];
                    }

                    if (!empty($appRelationCountry)) {
                        $lastUserAssigned = CampaignLead::query()
                            ->whereIn('account_manager', $appRelationCountry)
                            ->latest('id')
                            ->value('account_manager');

                        $keyLastUserAssignedIndex = array_search($lastUserAssigned, $appRelationCountry);
                        if ($keyLastUserAssignedIndex == count($appRelationCountry) - 1) {
                            $keyLastUserAssignedIndex = 0;
                        } else {
                            $keyLastUserAssignedIndex++;
                        }

                        $nextUserAssigned = $appRelationCountry[$keyLastUserAssignedIndex];
                    }
                }
            }

            if ($nextUserAssigned) {
                $first_name = $request->get('first_name');
                $last_name = $request->get('last_name');
                $email = $request->get('email');

                $leadData['account_manager'] = $nextUserAssigned;
            }

            if ($request->utm_data) {
                parse_str(str_replace('%26', '&', $request->utm_data), $utmArray);
                $leadData['utm_data'] = $utmArray;
            }

            $leadData['campaign_name'] = substr($leadData['campaign_name'], 0, 190);

            $leadObj = CampaignLead::createNewLead($leadData);
            if ($leadObj) {
                $managerUserObj = User::query()
                ->where('application_id', $nextUserAssigned)
                ->with([
                    'application.affiliateWebsite:id,name',
                ])->first();
                if ($managerUserObj) {
                    Mail::to($managerUserObj->email)->locale('en')->send(new LeadAssign($managerUserObj, $first_name, $last_name, $email, 'en'));
                }
            }

            $response = [
                'success' => false,
                'message' => 'failed to create lead',
                'data' => $leadObj ?? [],
            ];
        }

        return response()->json($response);
    }

    private function generatePromoCode()
    {
        do {
            $promoCode = strtoupper(Str::random(7));
        } while (UniversityLead::query()->where('promo_code', $promoCode)->exists());

        return $promoCode;
    }

    // create a new university lead from an external landing page
    public function createUniversityLead(Request $request)
    {
        $response = [];

        $lang = $request->lang ?? 'en';

        App::setLocale($lang);

        $host = $request->get('host') ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();

        $validator = Validator::make($request->all(), [
            'campaign_name' => 'required|string',
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'phone_number' => [
                'required',
                'string',
                'between:8,11', new UnsignedInteger(),
            ],
            'email' => [
                'required',
                'max:191',
                'email',
                Rule::unique(UniversityLead::class, 'email')->where('campaign_name', $request->get('campaign_name')),
            ],
            'terms' => 'nullable|boolean',
            'has_promo' => 'nullable',
            'notify_email' => 'nullable',
            'host' => 'nullable',
            'ip_address' => 'nullable|string|max:191',
            'id_type' => 'sometimes|numeric|in:' . implode(',', array_keys(UniversityLead::$id_types)),
            'id_number' => 'sometimes|string|max:191',
            'university_id' => ['sometimes', 'exists:universities,id,deleted_at,NULL'],
            'college_id' => ['sometimes', 'exists:university_colleges,id,deleted_at,NULL'],
            'university_id_number' => 'sometimes|string|max:191',
            'academic_year' => ['sometimes', 'numeric', 'min:1', 'max:6'],
            'id_image' => 'sometimes|image|mimes:jpeg,jpg,png|max:5120',
            'university_id_image' => 'sometimes|image|mimes:jpeg,jpg,png|max:5120',
        ]);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ];
        } else {
            $has_terms = $request->get('terms') ?? false;
            $has_promo_code = ($request->get('has_promo') && filter_var($request->get('has_promo'), FILTER_VALIDATE_BOOLEAN)) ? true : false;
            $has_notify_email = ($request->get('notify_email') && filter_var($request->get('notify_email'), FILTER_VALIDATE_BOOLEAN)) ? true : false;

            $leadData = $request->toArray();

            $leadData['campaign_name'] = substr($leadData['campaign_name'], 0, 190);
            $leadData['ip_address'] = $request->ip();
            $leadData['promo_code'] = $has_promo_code ? $this->generatePromoCode() : null;

            if ($request->hasFile('id_image')) {
                $leadData['id_image'] = file_upload('/storage/university-leads', $request->file('id_image'));
            }

            if ($request->hasFile('university_id_image')) {
                $leadData['university_id_image'] = file_upload('/storage/university-leads', $request->file('university_id_image'));
            }

            $leadObj = UniversityLead::query()->create([
                'campaign_name' => $leadData['campaign_name'],
                'promo_code' => $leadData['promo_code'],
                'first_name' => $leadData['first_name'],
                'last_name' => $leadData['last_name'],
                'email' => $leadData['email'],
                'phone_number' => $leadData['phone_number'],
                'id_type' => $leadData['id_type'] ?? null,
                'id_number' => $leadData['id_number'] ?? null,
                'university_id_number' => $leadData['university_id_number'] ?? null,
                'university_id' => $leadData['university_id'] ?? null,
                'college_id' => $leadData['college_id'] ?? null,
                'id_image' => $leadData['id_image'] ?? null,
                'university_id_image' => $leadData['university_id_image'] ?? null,
                'ip_address' => $leadData['ip_address'] ?? null,
                'academic_year' => $leadData['academic_year'] ?? null,
            ]);

            if ($leadObj->wasRecentlyCreated) {
                $response = [
                    'success' => true,
                    'message' => 'created successfully',
                    'data' => $leadObj,
                ];
            }

            try {
                if ($has_notify_email) {
                    Mail::to($leadObj->email)
                         ->locale($lang)
                         ->send(new UniversityLeadConfirmationMail(
                             source: $host,
                             lang: $lang,
                             has_terms: $has_terms,
                             has_promo_code: $has_promo_code,
                         ));
                }
            } catch (Exception $e) {
                report_error(['table_name' => 'university_lead_confirmation_mail'], $e);
            }
        }

        return response()->json($response);
    }

    // get countries list, ISO key and name
    public function getCountries(Request $request)
    {
        $lang = $request->get('lang') ?? 'en';
        $as_array = $request->boolean('as_array', true);

        $countries = resolve(CountryRepositoryInterface::class)
            ->getAllTranslated(locale: $lang)
            ->keyBy('name')
            ->sortBy('name');

        if ($as_array) {
            $countries = $countries->pluck('name', 'country_code')->toArray();
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $countries,
        ];

        return response()->json($response);
    }

    public function getUniversities(Request $request)
    {
        $lang = $request->get('lang') ?? 'en';
        $country_code = $request->get('country_code') ?? 'JO';
        $as_array = $request->query('as_array') ?? true;

        $universities = University::query()->whereHas('country', function ($c) use ($country_code) {
            $c->where('country_code', $country_code);
        })->get();

        $universities = University::getTranslatedContent($universities, $lang)->keyBy('name')->sortBy('name');

        if ($as_array) {
            $universities = $universities->pluck('name', 'id')->toArray();
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $universities,
        ];

        return response()->json($response, 200);
    }

    public function getUniversityColleges(Request $request)
    {
        $lang = $request->get('lang') ?? 'en';
        $university_id = $request->get('university_id') ?? null;
        $as_array = $request->query('as_array') ?? true;

        $university_college = UniversityCollege::query()->where('university_id', $university_id)->get();
        $university_college = UniversityCollege::getTranslatedContent($university_college, $lang)->keyBy('name')->sortBy('name');

        if ($as_array) {
            $university_college = $university_college->pluck('name', 'id')->toArray();
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $university_college,
        ];

        return response()->json($response, 200);
    }

    // get countries list, ISO key and name
    public function getCountry(Request $request)
    {
        $lang = $request->query('lang') ?? 'en';
        $id = $request->query('id') ?? null;
        $country_code = $request->query('country_code') ?? null;

        $countries = Country::query();

        if ($id) {
            $countries = $countries->where('id', $id);
        }
        if ($country_code) {
            $countries = $countries->where('country_code', $country_code);
        }

        $countries = Country::getTranslatedContent($countries->first(), $lang);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $countries,
        ];

        return response()->json($response);
    }

    public function getAccountForm(Request $request)
    {
        $lang = $request->query('lang') ?? 'en';
        $domain = $request->query('domain');
        $countryId = 0;
        $ingot_forms = [];
        $location = geo_location();
        if ($location && isset($location->id)) {
            $countryId = $location->id;
        }

        if ($domain) {
            $domain = str_ireplace(['http://', 'https://'], '', $domain);

            $ingot_forms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
                'where_in_arr' => ['key' => [
                    'client-agreement',
                    'terms-and-conditions',
                    'privacy-policy',
                    'ib-agreement',
                    'ib-rules-and-conditions',
                    'leverage-change-terms',
                    'cost-per-acquisition-agreement',
                    'referral-agreement',
                    'client-service-agreement',
                    'fsg',
                    'pds',
                    'tmd',
                ]],
                'where_json_contains' => ['countries' => ['all', $countryId]],
                'host' => $domain,
                'with_relations' => ['translations'],
            ]), $lang)->pluck('file', 'key')->toArray();

            foreach ($ingot_forms as $key => &$form) {
                $ingot_forms[$key] = asset('storage/account-forms/' . $form);
            }
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $ingot_forms,
        ];

        return response()->json($response);
    }

    public function getPhoneCode(Request $request)
    {
        $countryCode = $request->query('country_code');

        $countryCode = Country::countryCode($countryCode)
            ->pluck('phone_code')
            ->toArray();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $countryCode,
        ];

        return response()->json($response);
    }

    public function getCountryCode(Request $request)
    {
        $country_id = $request->query('country_id');

        $countryCode = Country::query()->where('id', $country_id)->first()?->country_code;

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $countryCode,
        ];

        return response()->json($response);
    }

    // get currencies
    public function getCurrencies(Request $request)
    {
        $as_array = $request->query('as_array') ?? true;
        $code = $request->query('code') ?? null;

        $currencies = Currency::query()->where('is_walletable', '1');

        if ($code) {
            $currencies = $currencies->where('code', $code);
        }

        if ($as_array) {
            $currencies = $currencies->pluck('code', 'id')->toArray();
        } else {
            $currencies = $currencies->get();
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $currencies,
        ];

        return response()->json($response);
    }

    public function getProductCategories(Request $request)
    {
        $lang = $request->query('lang') ?? 'en';
        $params = $request->query('params') ?? [];

        $categories = ProductCategory::getTranslatedContent(ProductCategory::getData(new ProductCategory(), $params), $lang);
        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $categories,
        ];

        return response()->json($response);
    }

    public function getWebinars(Request $request)
    {
        $lang = $request->query('lang') ?? 'en';
        $incomming = $request->query('incomming') ?? 0;
        $ids = $request->query('ids') ?? [];

        $withCount = $request->query('withCount') ?? null;

        $data = Webinar::query();
        if ($incomming) {
            $data = $data->where('start_time', '>', now());
        }

        if (count($ids) > 0) {
            $data->whereIn('id', $ids);
        }

        if ($withCount) {
            $data->withCount($withCount);
        }

        $data = $data
            ->basedAffiliateWebsite()
            ->orderBy('start_time')
            ->get();

        $data = Webinar::getTranslatedContent($data, $lang)->sortBy('last');

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getReferrals(Request $request)
    {
        $ref_code = $request->query('ref_code') ?? null;

        $referrals = Referral::query();
        if ($ref_code) {
            $referrals = $referrals->where('ref_code', $ref_code);
        }
        $referrals = $referrals->get();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $referrals,
        ];

        return response()->json($response);
    }

    public function createSeminar(Request $request)
    {
        $name = $request->query('name') ?? null;

        $data = Seminar::create([
            'name' => $name,
            'date' => now(),
        ]);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getSeminar(Request $request)
    {
        $seminar_id = $request->query('seminar_id') ?? null;
        $name = $request->query('name') ?? null;

        $data = Seminar::query();

        if ($seminar_id || $name) {
            if ($seminar_id) {
                $data->where('id', $seminar_id);
            }
            if ($name) {
                $data->where('name', $name);
            }
            $data = $data->first();
        } else {
            $data = null;
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function createSeminarUser(Request $request)
    {
        $seminar_id = $request->get('seminar_id');
        $first_name = $request->get('first_name');
        $last_name = $request->get('last_name');
        $email = $request->get('email');
        $mobile = $request->get('mobile');
        $country_id = $request->get('country_id');
        $attend = $request->get('attend') ?? '0';
        $source = $request->get('source');
        $host = $request->get('host') ?? AffiliateWebsite::getDefaultAffiliateWebsiteName();

        $country_code = null;
        if ($country_id) {
            $country_code = Country::query()->where('id', $country_id)->value('country_code');
        }

        $validator = Validator::make($request->all(), [
            'seminar_id' => 'required|exists:seminars,id,deleted_at,NULL',
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => ['required', 'max:191', 'email', Rule::unique(SeminarUser::class, 'email')->where('seminar_id', $seminar_id)],
            'mobile' => (new Phone())->country([$country_code]),
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'attend' => 'nullable|in:0,1',
            'source' => 'nullable',
            'host' => 'nullable',
        ]);

        if ($validator->fails()) {
            $response = [
                'success' => false,
                'message' => 'invalid data found when processing input',
                'data' => $validator->messages(),
            ];
        } else {
            $seminar = Seminar::query()->withAggregate('language', 'abbreviation')->find($seminar_id);
            if (!$seminar) {
                $response = [
                    'success' => false,
                    'message' => 'Seminar not found',
                    'data' => [],
                ];
            } else {
                $affiliate_website = AffiliateWebsite::query()->where(function ($s) use ($host) {
                    $s->where('name', $host)
                        ->orWhereJsonContains('aliases', $host);
                })->first();

                $affiliate_website_id = $affiliate_website->id;

                $entity_id = $affiliate_website->regulation_entity_id;

                $data = SeminarUser::query()->create([
                    'seminar_id' => $seminar_id,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email,
                    'mobile' => $mobile,
                    'country_id' => $country_id,
                    'attend' => $attend,
                    'source' => $source,
                    'account_manager' => $nextUserAssigned ?? null,
                    'affiliate_website_id' => $affiliate_website_id,
                ]);

                Mail::to($email)
                    ->locale($seminar->language_abbreviation)
                    ->send(new SeminarRegisterConfirmation($seminar, $seminar->language_abbreviation));

                if ($entity_id || $country_id || $source) {
                    $appRelationCountry = AppRelationCountryAssign::query()
                        ->when($country_id && $entity_id, function ($q) use ($country_id, $entity_id) {
                            $q->whereJsonContains('country_ids', (string) $country_id)
                            ->whereJsonContains('entities', $entity_id);
                        })
                        ->when($country_id && !$entity_id, function ($q) use ($country_id) {
                            $q->whereJsonContains('country_ids', (string) $country_id);
                        })
                        ->when($entity_id && !$country_id, function ($q) use ($entity_id) {
                            $q->whereJsonContains('entities', $entity_id);
                        })
                        ->whereNotNull('application_ids')
                        ->where('application_ids', '!=', '[]')
                        ->where('application_ids', '!=', '')
                        ->pluck('application_ids')
                        ->first();

                    if ($appRelationCountry) {
                        $lastUserAssigned = SeminarUser::query()
                            ->whereIn('account_manager', (array) $appRelationCountry)
                            ->latest('id')
                            ->pluck('account_manager')
                            ->first();

                        $keyLastUserAssignedIndex = array_search($lastUserAssigned, $appRelationCountry);

                        if ($keyLastUserAssignedIndex == count($appRelationCountry) - 1) {
                            $keyLastUserAssignedIndex = 0;
                        } else {
                            $keyLastUserAssignedIndex++;
                        }

                        $nextUserAssigned = $appRelationCountry[$keyLastUserAssignedIndex];
                        if ($nextUserAssigned) {
                            $manager_email = User::query()->where('application_id', $nextUserAssigned)->value('email');
                            $user = User::query()->where('application_id', $nextUserAssigned)->first();
                            Mail::to($manager_email)->locale('en')->send(new LeadAssign($user, $first_name, $last_name, $email, 'en'));
                        }
                    }
                }
            }

            $response = [
                'success' => true,
                'message' => 'success',
                'data' => $data,
            ];
        }

        return response()->json($response);
    }

    public function getSeminarUser(Request $request)
    {
        $seminar_id = $request->query('seminar_id');
        $email = $request->query('email');
        $mobile = $request->query('mobile');

        $data = SeminarUser::query()->where('seminar_id', $seminar_id);

        if ($email || $mobile) {
            if ($mobile) {
                $data->where('mobile', $mobile);
            }
            if ($email) {
                $data->where('email', $email);
            }
            $data = $data->first();
        } else {
            $data = null;
        }

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function setSeminarUserAttend(Request $request, SeminarUser $user)
    {
        $attend = $request->get('attend');

        $user->update(['attend' => $attend]);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $user,
        ];

        return response()->json($response);
    }

    // TO DO: check this function for security purposes
    public function getUser(Request $request)
    {
        $email = $request->query('email');

        $data = User::query()->where('email', $email)->first();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function detectReferralSource(Request $request)
    {
        $source = $request->query('source') ?? null;
        $data = IngotHelper::detectReferralSource($source);
        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getProductCategoryExamples(Request $request)
    {
        $data = ProductCategory::$category_examples;

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getAffiliateConfig(Request $request)
    {
        $affiliateName = $request->query('affiliate_name');
        $key = $request->query('key') ?? null;

        $data = AffiliateWebsiteConfig::getCurrentAffiliateConfig($key, $affiliateName);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getAffiliateTranslatableConfig(Request $request)
    {
        $lang = $request->query('lang') ?? 'en';
        $affiliateName = $request->query('affiliate_name');
        $key = $request->query('key') ?? null;

        $data = AffiliateWebsiteTranslatableConfig::getCurrentAffiliateConfig($key, $affiliateName, $lang);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
            'affiliateName' => $affiliateName,
        ];

        return response()->json($response);
    }

    public function getAffiliateWebsite(Request $request)
    {
        $affiliateName = $request->query('affiliate_name');

        $data = AffiliateWebsite::query()
            ->where('name', $affiliateName)
            ->orWhereJsonContains('aliases', $affiliateName)
            ->first();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function getLanguage(Request $request)
    {
        $abbreviation = $request->query('abbreviation');

        $data = Language::where('abbreviation', $abbreviation)->first();

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function checkSiteLicenseCountry(Request $request)
    {
        $affiliateName = $request->query('affiliate_name') ?? null;
        $country_id = $request->query('country_id') ?? null;

        $data = SiteLicenseHelper::checkCountry($country_id, $affiliateName);

        $response = [
            'success' => true,
            'message' => 'success',
            'data' => $data,
        ];

        return response()->json($response);
    }

    public function skipExpoDubai()
    {
        session()->put('skip_expo_dubai_campaign', true);

        return response()->json(['success' => true]);
    }

    public function closeExpoDubai(Request $request)
    {
        $user = $request->user();

        InternalEvent::query()->updateOrCreate([
            'application_id' => $user->application_id,
            'event_name' => InternalEvent::CLOSE_EXPO_DUBAI_CAMPAIGN,
        ], [
            'status' => 'rejected',
        ]);

        return response()->json(['success' => true]);
    }

    public function skipKenyaSeminar()
    {
        session()->put('skip_kenya_seminar_campaign', true);

        return response()->json(['success' => true]);
    }

    public function closeKenyaSeminar(Request $request)
    {
        $user = $request->user();

        InternalEvent::query()->updateOrCreate([
            'application_id' => $user->application_id,
            'event_name' => InternalEvent::OPEN_KENYA_SEMINAR,
        ], [
            'status' => 'approved',
        ]);

        return response()->json(['success' => true]);
    }
}
