<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserPreferencesKeysEnum;
use App\Events\User\UserProfileInformationUpdated;
use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Jobs\RegisterWithLegalDocumentsJob;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyClient;
use App\Mail\DocumentUpdated;
use App\Mail\RegisterWelcome;
use App\Mail\UserInformationUpdated;
use App\Models\Application;
use App\Models\AppWallet;
use App\Models\AsicQuestion;
use App\Models\CompanyHoldersOwners;
use App\Models\Country;
use App\Models\Gender;
use App\Models\IngotAe\Registration as IngotAeRegistration;
use App\Models\Language;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\TemporaryData;
use App\Models\Timezone;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserEligibilityTrial;
use App\Models\UserPhone;
use App\Models\UserPreference;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;
use App\Rules\AcceptedRegulationCountry;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ProfileController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function profileVerification()
    {
        $user = $this->user;

        abort_if(!$user->can('complete-account'), 403);

        return view('templates.crm.members.account-verification', compact('user'));
    }

    public function profileInformation()
    {
        $user = $this->user;

        $countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId();

        $nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId();

        $genders = Gender::getGenders();

        $isEmployeeOrAdmin = $this->user->canAny(['access-employee-account', 'access-admin-account']);
        $hasMultiplePhoneNumbers = $this->user->can(['access-account-manager-account']);

        $userPhones = collect($user->phones)->keyBy('regulation_entity_id')->toArray();

        $entities = RegulationEntity::query()->withWhereHas('affiliateWebsite') ->get();

        return view('templates.crm.members.profile-information', compact(
            'userPhones',
            'user',
            'entities',
            'countries',
            'nationalities',
            'genders',
            'isEmployeeOrAdmin',
            'hasMultiplePhoneNumbers'
        ));
    }

    public function storeProfileInformation(Request $request)
    {
        $user = $this->user;

        $old_data = clone $user;

        $isEmployeeOrAdmin = $this->user->canAny(['access-employee-account', 'access-admin-account']);
        $hasMultiplePhoneNumbers = $this->user->can(['access-account-manager-account']);

        $rules = [
            'first_name' => 'required|string|alpha_spaces|max:50',
            'last_name' => 'required|string|alpha_spaces|max:50',
            'email' => 'required|email|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
            'gender' => 'required|exists:genders,id,deleted_at,NULL',
            'birthdate' => 'required|date|date_format:Y-m-d|before:-18 years',
            'country_id' => [
                'required',
                'numeric',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(application: $user->application),
            ],
            'citizenship_id' => [
                'required',
                'numeric',
                'exists:countries,id,deleted_at,NULL',
                new AcceptedRegulationCountry(application: $user->application),
            ],
            'city' => 'required|string|max:191',
            'address' => 'required|string|max:191',
            'user_as_holder' => 'nullable',
            'percentage_shareholding' => 'nullable|required_if:user_as_holder,1|numeric',
            'front_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'back_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'residence' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'job_title' => 'nullable|string',
        ];

        if ($hasMultiplePhoneNumbers) {
            $rules += [
                'phones' => 'required|array',
                'phones.*.post_code' => 'required_with:phones.*.phone_number|string|max:5',
                'phones.*.phone_number' => 'required_with:phones.*.post_code|integer',
            ];
        } else {
            $newPhone = convert_to_e164_with_hyphen($request->phone_number, $request->post_code);
            $rules += [
                'post_code' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{1,5}$/',
                ],
                'phone_number' => ['required', 'integer', new UnsignedInteger(), new UniquePhone($newPhone, $user->id)],
            ];
        }

        $request->merge([
            'phones' => $request->collect('phones')
                ->filter(function ($phone) {
                    if (blank($phone['post_code']) && !blank($phone['phone_number'])) {
                        return true;
                    }

                    if (!blank($phone['post_code']) && blank($phone['phone_number'])) {
                        return true;
                    }

                    return !blank($phone['post_code']) && !blank($phone['phone_number']);
                })
                ->toArray(),
        ]);

        $validatedData = $this->validate($request, $rules);

        $user_phone = $user->phone;
        if (isset($validatedData['phones']) && $hasMultiplePhoneNumbers) {
            foreach ($validatedData['phones'] as $entity_id => $phone) {
                if (isset($phone['post_code'], $phone['phone_number'])) {
                    $user_phone = $phone['post_code'] . '-' . $phone['phone_number'];
                    $isDefault = $entity_id == $request->get('default_phone');

                    $user->phones()->updateOrCreate([
                        'regulation_entity_id' => $entity_id,
                    ], [
                        'phone' => $user_phone,
                        'default' => $isDefault,
                    ]);
                }
            }

            $defaultUserPhone = UserPhone::query()->where('user_id', $user->id)->where('default', 1)->exists();
            if (!$defaultUserPhone) {
                UserPhone::query()->where('user_id', $user->id)->first()->update(['default' => 1]);
            }
        } else {
            $user_phone = $validatedData['post_code'] . '-' . $validatedData['phone_number'];
            $user->phone = $user_phone;
        }

        // getting data
        $user->gender_id = $validatedData['gender'];
        $user->first_name = $validatedData['first_name'];
        $user->last_name = $validatedData['last_name'];
        $user->email = $validatedData['email'];
        $user->citizenship_id = $validatedData['citizenship_id'];
        $user->country_id = $validatedData['country_id'];
        $user->city = $validatedData['city'];
        $user->address = $validatedData['address'];
        $user->birthdate = $validatedData['birthdate'];

        // update job title
        if ($jobTitle = $request->get('job_title')) {
            $user->storeJobTitle($jobTitle);
        }

        if ($user->can('approved-account') && !$isEmployeeOrAdmin) {
            if (!$user->isDirty()) {
                $request->session()->flash('info', trans('content.no_changes'));
            } else {
                $old = [
                    'gender_id' => $old_data->gender_id,
                    'birthdate' => $old_data->birthdate,
                    'phone' => $old_data->phone,
                    'first_name' => $old_data->first_name,
                    'last_name' => $old_data->last_name,
                    'email' => $old_data->email,
                    'citizenship_id' => (string) $old_data->citizenship_id,
                    'country_id' => (string) $old_data->country_id,
                    'city' => $old_data->city,
                    'address' => $old_data->address,
                ];

                $new = [
                    'gender_id' => $validatedData['gender'],
                    'birthdate' => $validatedData['birthdate'],
                    'phone' => $user_phone,
                    'first_name' => $validatedData['first_name'],
                    'last_name' => $validatedData['last_name'],
                    'email' => $validatedData['email'],
                    'citizenship_id' => $validatedData['citizenship_id'],
                    'country_id' => $validatedData['country_id'],
                    'city' => $validatedData['city'],
                    'address' => $validatedData['address'],
                ];

                // create order
                $role_id = Role::assigneeBasedWorkflow('order', 'update_profile_information', $user->application?->affiliate_website_id);

                $order = Order::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'order_type_id' => OrderType::query()->where('key', 'update_profile_information')->value('id'),
                    'status' => Order::STATUS_PENDING,
                ], [
                    'role_id' => $role_id->id,
                    'executed_by' => auth()->user()?->id,
                    'ip_address' => ip_address(),
                ]);

                $table_name = 'profile_information';
                $temp_data = TemporaryData::firstOrNew(['user_id' => $user->id, 'table_name' => $table_name]);
                $temp_data->user_id = $user->id;
                $temp_data->application_id = $user->application_id;
                $temp_data->table_name = $table_name;
                $temp_data->ip_address = $request->ip();
                $temp_data->order_id = $order->id;
                $temp_data->old = json_encode(array_diff_assoc($old, $new));
                $temp_data->new = json_encode(array_diff_assoc($new, $old));
                $temp_data->save();

                try {
                    $notify_roles = Role::notificationListBasedWorkflow(
                        category: 'order',
                        type: 'update_profile_information',
                        affiliate_website_id: $user->application?->affiliate_website_id
                    );

                    if ($notify_roles) {
                        Mail::to($notify_roles)->locale('en')->send(new UserInformationUpdated($user, authUser: auth()->user(), lang: 'en'));
                    }
                } catch (Throwable $e) {
                }

                $request->session()->flash('info', trans('content.request_was_sent_for_review'));
            }
        } else {
            $user->save();

            UserProfileInformationUpdated::dispatch($user->application);

            if (in_array($user->role->name, Role::$client_roles) && (!blank($user->first_name) && !blank($user->last_name))) {
                // update the metatrader account information with the new data
                dispatch(new UpdateMtAccountInfoJob([
                    'phone' => $user_phone,
                    'first_name' => $validatedData['first_name'],
                    'last_name' => $validatedData['last_name'],
                    'email' => $validatedData['email'],
                    'country_id' => $validatedData['country_id'],
                    'city' => $validatedData['city'],
                    'address' => $validatedData['address'],
                ], $user->application));
            }

            IngotAeRegistration::createNewRegistration($user->application);

            if ($user->can('access-corporate-account')) {
                if ($request->has('user_as_holder')) {
                    CompanyHoldersOwners::updateOrCreate(['user_id' => $user->id], [
                        'percentage_shareholding' => $request->get('percentage_shareholding'),
                        'company_id' => $user->application->company->id,
                    ]);

                    Application::updateApplicationStrength('company_holders', $user);
                } else {
                    CompanyHoldersOwners::query()->where('user_id', $user->id)->delete();
                    if (count($user->application->company->companyHoldersOwners) == 0) {
                        Application::updateApplicationStrength('company_holders', $user, 0);
                    }
                }
            }

            Application::updateApplicationStrength('profile_information->' . $user->id, $user);

            $request->session()->flash('success', trans('content.profile_info_updated_successfully'));
        }

        return redirect()->back();
    }

    public function profilePassword()
    {
        $user = $this->user;

        return view('templates.crm.members.profile-password', compact('user'));
    }

    public function storeProfilePassword(Request $request)
    {
        $user = $this->user;

        // validate current and new password
        $request->validate([
            'current_password' => 'required',
            'new_password' => [
                'required',
                'different:current_password',
                'confirmed',
                'min:8',
                new StrongPassword($user),
            ],
            'new_password_confirmation' => 'required',
        ], [
            'new_password.regex' => trans('content.new_password_rule'),
            'current_password.current_password' => trans('content.current_password_not_correct'),
        ]);

        // update the user password
        $user->password = Hash::make($request->new_password);

        // add password to the password history
        $user->passwords()->create([
            'password' => $user->password,
        ]);

        $user->save();

        try {
            Mail::to($user->getRawOriginal('email'))->send(new ChangePasswordNotifyClient($user));
        } catch (Throwable $e) {
        }

        $request->session()->flash('success', trans('content.password_updated_successfully'));

        return back();
    }

    public function profilePreferences()
    {
        $user = $this->user;

        $preferences = user_preferences(
            user: $user
        );

        $subscription_keys = UserPreference::SubscriptionKeys;

        $timezones = Timezone::query()->pluck('name', 'id')->toArray();

        $languages = Language::getTranslatedContent(Language::getData(new Language(), [
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('name', 'id')->toArray();

        return view('templates.crm.members.profile-preferences', compact('preferences', 'timezones', 'languages', 'subscription_keys'));
    }

    public function storeProfilePreferences(Request $request)
    {
        $user = $this->user;
        $payload = $request->validate([
            'language_id' => 'required|exists:languages,id,deleted_at,NULL',
            'timezone_id' => 'nullable|exists:timezones,id,deleted_at,NULL',
            'notification_subscription' => 'nullable|array',
            'notification_subscription.*' => 'nullable|in:' . implode(',', UserPreference::SubscriptionKeys),
            'sales' => 'nullable|array',
        ]);

        $payload['notification_subscription'] ??= [];
        $payload['sales'] ??= [];

        $user->pref_lang = $request->language_id;
        $user->timezone_id = $request->timezone_id ?? null;
        $user->save();

        Cache::forget("country_timezone_{$user->id}");

        resolve(UserPreferenceRepositoryInterface::class)->updateOrCreateByUser(
            user: $user,
            data: $payload
        );

        $request->session()->flash('success', trans('content.preferences_updated_successfully'));

        return back();
    }

    public function storeProfileImage(Request $request)
    {
        $user = $this->user;

        $this->validate(request(), [
            'profile_pic' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:3072',
        ]);

        if ($request->hasFile('profile_pic')) {
            $file = $request->file('profile_pic');
            $file_name = file_upload('/storage/users/', $file);
            $user->profile_pic = $file_name;
            $user->save();
        }

        return redirect()->back();
    }

    public function storeThemeMode()
    {
        $themePreference = user_preferences(
            key: UserPreferencesKeysEnum::THEME,
            user: $this->user
        );

        if ($themePreference) {
            $preference = [
                'theme' => $themePreference === 'light' ? 'dark' : 'light'
            ];
        } else {
            $preference = [
                'theme' => 'dark'
            ];
        }

        resolve(UserPreferenceRepositoryInterface::class)->updateOrCreateByUser(
            user: $this->user->id,
            data: $preference
        );

        return response(['status' => 'success']);
    }

    public function storePersonalDocuments(Request $request, $user_id = null)
    {
        $user = $user_id ? User::find($user_id) : $this->user;
        $isAdmin = false;

        abort_if(!$user->can('access-user-account') && !$this->user->can('edit-manage_application'), 403);

        if ($this->user->can('edit-manage_application')) {
            $isAdmin = true;
            abort_if(!Application::isMyApplication($user->application_id), 403);
        }

        $user_id = $user->id;
        $doc_type = null;
        $old = $new = [];

        $rules = [
            'front_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'back_id' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'residence' => 'file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ];

        if ($user->can('access-corporate-account') && !$user->can('approved-account')) {
            $my_documents = $user->userDocument->pluck('type')->toArray();
            $rules['front_id'] .= !in_array('id_card_1', $my_documents) ? '|required' : '';
            $rules['back_id'] .= !in_array('id_card_2', $my_documents) ? '|required' : '';
            $rules['residence'] .= !in_array('utility_bill', $my_documents) ? '|required' : '';
        }

        $this->validate(request(), $rules);

        if ($request->hasFile('front_id')) {
            $file = $request->file('front_id');
            $file_name = file_upload('/storage/user-documents/', $file);

            $front_id = UserDocument::query()->where('type', 'id_card_1')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['user_documents']['id_card_1'] = $front_id->path;
                $new['user_documents']['id_card_1'] = $file_name;
            } else {
                $front_id->path = $file_name;
                $front_id->user_id = $user_id;
                $front_id->type = $doc_type = 'id_card_1';
                $front_id->save();
            }
        }

        if ($request->hasFile('back_id')) {
            $file = $request->file('back_id');

            $file_name = file_upload('/storage/user-documents/', $file);

            $back_id = UserDocument::query()->where('type', 'id_card_2')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['user_documents']['id_card_2'] = $back_id->path;
                $new['user_documents']['id_card_2'] = $file_name;
            } else {
                $back_id->path = $file_name;
                $back_id->user_id = $user_id;
                $back_id->type = $doc_type = 'id_card_2';
                $back_id->save();
            }
        }

        if ($request->hasFile('residence')) {
            $file = $request->file('residence');
            $file_name = file_upload('/storage/user-documents/', $file);
            $residence = UserDocument::query()->where('type', 'utility_bill')->firstOrNew(['user_id' => $user_id]);
            if (!$isAdmin && $user->can('approved-account')) {
                $old['user_documents']['utility_bill'] = $residence->path;
                $new['user_documents']['utility_bill'] = $file_name;
            } else {
                $residence->path = $file_name;
                $residence->user_id = $user_id;
                $residence->type = $doc_type = 'utility_bill';
                $residence->save();
            }
        }

        $notify_roles = Role::notificationListBasedWorkflow(
            category: 'order',
            type: 'update_profile_documents',
            affiliate_website_id: $user->application?->affiliate_website_id
        );

        if (!empty($new)) {
            $role_id = Role::assigneeBasedWorkflow('order', 'update_profile_documents', $user->application?->affiliate_website_id);

            $order = Order::query()->updateOrCreate([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'order_type_id' => OrderType::query()->where('key', 'update_profile_documents')->value('id'),
                'status' => Order::STATUS_PENDING,
            ], [
                'role_id' => $role_id->id,
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            $table_name = 'user_documents';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $user->id;
            $temp_data->application_id = $user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = $request->ip();
            $temp_data->order_id = $order->id;

            $old_diff = [];
            $new_diff = [];
            foreach ($old as $key => $value) {
                $old_diff[$key] = json_encode(array_diff_assoc($value, $new[$key]));
                $new_diff[$key] = json_encode(array_diff_assoc($new[$key], $value));
            }
            $temp_data->old = json_encode($old_diff);
            $temp_data->new = json_encode($new_diff);
            $temp_data->save();

            if ($notify_roles) {
                MailHelper::sendOrderNotification($order);
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));

            return redirect()->back();
        }

        // update profile strength
        $documents = UserDocument::query()->where('user_id', $user_id)->get();
        if (count($documents) >= 3) {
            Application::updateApplicationStrength('documents->' . $user_id, $user);
        } else {
            if ($doc_type) {
                try {
                    if ($notify_roles) {
                        Mail::to($notify_roles)->locale('en')->send(new DocumentUpdated($user, $doc_type, 'en'));
                    }
                } catch (Throwable $e) {
                }
            }
        }

        $request->session()->flash('success', trans('content.documents_updated_successfully'));

        return redirect()->back();
    }

    public function storeClientEligibility(Request $request)
    {
        $user = $this->user;
        $user_strength = Application::getApplicationStrength($user);
        if (!$user->can('approved-account') && array_key_exists('client_eligibility', $user_strength['strength_data'])) {
            $user_eligibilities = $user->application->userEligibility()->get();
            $rules = [];
            $questions_answers = [];
            foreach ($user_eligibilities as $eligibility) {
                $question_details = $eligibility->asicQuestion()->first();
                foreach ($question_details->asicAnswer()->get() as $item) {
                    $questions_answers[$question_details->id][$item->id] = $item->correct;
                }
                $rules['question.' . $eligibility->asic_question_id] = 'required|in:' . implode(',', array_keys($questions_answers[$question_details->id]));
            }
            $client_answers = $this->validate($request, $rules);

            $required_correct_answers = 3;
            $correct_answers_count = 0;
            foreach ($client_answers['question'] as $question => $answer) {
                if ($questions_answers[$question][$answer]) {
                    $correct_answers_count++;
                }
            }

            $user_trial = UserEligibilityTrial::query()->where('application_id', $user->application_id)->where('type', UserEligibilityTrial::KYC)->first();
            if (!empty($user_trial)) {
                $user_trial->count = $user_trial->count + 1;
                $user_trial->save();
            } else {
                UserEligibilityTrial::query()->create([
                    'application_id' => $user->application_id,
                    'count' => 1,
                    'type' => UserEligibilityTrial::KYC,
                ]);
            }

            if ($correct_answers_count < $required_correct_answers) {
                $random_questions = AsicQuestion::query()->where('type', AsicQuestion::KYC)->inRandomOrder()->take(5)->pluck('id')->toArray();
                $i = 0;

                foreach ($user_eligibilities as &$eligibility) {
                    $eligibility->asic_answer_id = null;
                    $eligibility->asic_question_id = $random_questions[$i++];
                    $eligibility->save();
                }

                Application::updateApplicationStrength('client_eligibility', $user, '0');

                Application::query()->where('id', $user->application_id)->update(['completed' => '0']);
                if ($user_trial->count == 1) {
                    $request->session()->flash('fail', trans('content.failed_eligibility_test'));
                }

                return redirect()->back();
            }

            foreach ($user_eligibilities as &$question) {
                $question->asic_answer_id = $client_answers['question'][$question->asic_question_id];
                $question->save();
            }

            Application::updateApplicationStrength('client_eligibility', $user);

            $request->session()->flash('success', trans('content.eligibility_updated_successfully'));

            return redirect()->back();
        } else {
            abort(403);
        }
    }

    public function showIbOffer()
    {
        $user = $this->user;

        $ib_offer = $user->application->ibOffer()->with(['mtAccount'])->latest('id')->get();

        return view('templates.crm.members.ib-offer', compact('ib_offer'));
    }

    public function profileDocument(Request $request)
    {
        $user = $this->user;
        $company_holders_owners = [];

        $user_documents = $user->userDocument()->pluck('path', 'type')->toArray();
        if ($user->can('access-corporate-account')) {
            $company_holders_owners = $user->application->company->companyHoldersOwners()->with('user', 'userDocument')->whereNull('user_id')->get();
        }

        $company = $user->application->company;

        $all_company_documents = $company?->companyDocuments->pluck('path', 'type')->toArray();

        if (!empty($all_company_documents)) {
            $user_documents = array_merge($user_documents, $all_company_documents);
        }

        return view('templates.crm.members.update-documents', compact('user', 'user_documents', 'company_holders_owners'));
    }

    public function uploadDocuments()
    {
        $iso = auth()->user()?->application?->affiliateWebsite?->iso;

        $id_wise = affiliate_config_key('idwise_enabled', $iso);
        if ($id_wise) {
            return view('templates.crm.members.upload-documents');
        } else {
            return redirect()->back();
        }
    }

    public function profileSecurityPreferences()
    {
        return view('templates.crm.members.security-preferences');
    }

    public function storeStepTwoRegistration(Request $request)
    {
        try {
            $user = User::query()
            ->with([
                'application.mainAppWallet',
                'application.appType:id,name',
            ])
            ->findOrFail(auth()->user()->id);

            $isAnonymous = $user->isAnonymous();

            $rules = [
                'first_name' => [
                    'nullable',
                    'string',
                    'alpha_spaces',
                    'max:50',
                    Rule::requiredIf(function () use ($isAnonymous) {
                        return $isAnonymous;
                    }),
                ],
                'last_name' => [
                    'nullable',
                    'string',
                    'alpha_spaces',
                    'max:50',
                    Rule::requiredIf(function () use ($isAnonymous) {
                        return $isAnonymous;
                    }),
                ],
                'wallet_currency' => [
                    'nullable',
                    'exists:currencies,id,deleted_at,NULL',
                    Rule::requiredIf(function () use ($user) {
                        return $user->can('auth-wallet') && !$user->application?->mainAppWallet;
                    }),
                ],
                'confirm1' => 'required|accepted',
            ];

            $taxCountries = Country::query()->whereIn('country_code', Country::$tax_countries)->pluck('id')->toArray();
            if (in_array($user->country_id, $taxCountries)) {
                $rules['confirm2'] = 'required|accepted';
            }

            if ($user->can('access-asic-regulation')) {
                $rules['confirm3'] = 'required|accepted';
            }

            if ($user->can('access-jsc-regulation')) {
                $rules['confirm3'] = 'required|accepted';
                $rules['confirm4'] = 'required|accepted';
                $rules['confirm5'] = 'required|accepted';
            }

            $validatedData = Validator::make($request->all(), $rules);

            if ($validatedData->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validatedData->messages(),
                    'message' => 'Please correct the highlighted fields.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            if ($isAnonymous) {
                $user->first_name = $request->first_name ?? null;
                $user->last_name = $request->last_name ?? null;
            }

            if ($user->save()) {
                $app_wallet = $user?->application?->mainAppWallet;
                if (!$app_wallet && isset($request->wallet_currency)) {
                    AppWallet::query()->updateOrCreate([
                        'application_id' => $user?->application_id,
                        'currency_id' => $request->wallet_currency,
                    ], [
                        'balance' => 00.00,
                    ]);
                }

                $appType = $user->application->appType->name;
                $locale = locale() ?? 'en';

                UserProfileInformationUpdated::dispatch($user->application);

                $registrationMailer = new RegisterWelcome(
                    user: $user,
                    userLocale: $locale
                );

                dispatch(new RegisterWithLegalDocumentsJob(
                    $user,
                    $registrationMailer,
                    null,
                    $appType
                ))->onQueue(config('queue.queues_names.web.notify'));

                IngotAeRegistration::createNewRegistration($user->application);

                session()->put('step_two_completed', true);

                return response()->json([
                    'success' => true,
                    'refresh' => true,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Unable to save user data.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function assignCyprusRiskWarning(Request $request)
    {
         try {
            $user = User::query()->findOrFail(auth()->user()->id);

            $rules = [
                'confirm' => 'required|accepted',
            ];

            $validatedData = Validator::make($request->all(), $rules);

            if ($validatedData->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validatedData->messages(),
                    'message' => 'Please correct the highlighted fields.',
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            if ($user) {
                $locale = locale() ?? 'en';
                $appType = $user->application->appType->name;

                //new email
                $registrationMailer = new RegisterWelcome(
                    user: $user,
                    userLocale: $locale
                );

                // new job or use same job
                dispatch(new RegisterWithLegalDocumentsJob(
                    $user,
                    $registrationMailer,
                    null,
                    $appType
                ))->onQueue(config('queue.queues_names.web.notify'));

                $user->extra()->updateOrCreate([], ['score_docs_signed_at' => now()]);

                return response()->json([
                    'success' => true,
                    'refresh' => true,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Unable to save user data.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
