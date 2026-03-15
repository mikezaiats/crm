<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\KYCSubmission;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Models\Province;
use App\Models\UserExtra;
use App\Models\UserTitle;
use App\Rules\UniquePhone;
use App\Models\Application;
use Illuminate\Support\Arr;
use App\Models\UserDocument;
use App\Models\MaritalStatus;
use App\Rules\StrongPassword;
use App\Rules\WithoutNumbers;
use App\Models\BusinessSector;
use App\Rules\ArabicAlphaDash;
use App\Rules\UnsignedInteger;
use App\Rules\ValidExpiryDate;
use App\Models\Professionalism;
use Illuminate\Validation\Rule;
use App\Traits\ManafIntegration;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Rules\EnglishAlphaNumberDash;
use App\Traits\WithCustomFileUploads;
use App\Models\UserSourceOfFundAnswer;
use App\Rules\AcceptedRegulationCountry;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\RedirectsImpersonationUser;
use Illuminate\Validation\ConditionalRules;

/*
Account type: Individual && Agent (Individual) && Demo
Entities: JSC
*/
class KycProfileJsc extends Component
{
    use WithCustomFileUploads;
    use ManafIntegration;
    use RedirectsImpersonationUser;
    use KYCSubmission;
    use HandlesKycStepNavigation;

    public $currentStep = 0;

    public $numberOfSteps = 5;

    public $form;

    public $forms;

    public $user;

    public $password = '';

    public $userTitles;

    public $countries;

    public $place_of_birth_countries;

    public $nationalities;

    public $genders;

    public $marital_statuses;

    public $user_extra_id;

    public $professionalisms;

    public $professionalism_titles;

    public $employment_data;

    public $business_province_id;

    public $business_country;

    public $business_provinces_ids;

    public $business_city;

    public $user_identity_documents;

    public $affiliate_website_id;

    public $residence;

    public $joCountryId;

    public $professionalism_fields = [];

    public $first_name;

    public $city;

    public $province;

    public $provinces_ids;

    public $last_name;

    public $first_name_en;

    public $second_name_en;

    public $third_name_en;

    public $last_name_en;

    public $first_name_ar;

    public $second_name_ar;

    public $third_name_ar;

    public $last_name_ar;

    public $email;

    public $gender_id;

    public $post_code;

    public $is_jordanian = false;

    public $phone;

    public $user_title_id;

    public $marital_status_id;

    public $citizenship_id;

    public $academic_qualification;

    public $country_id;

    public $expiry_date;

    public $place_of_birth;

    public $address;

    public $birthdate;

    public $id_number;

    public $serial_number;

    public $passport_number;

    public $id_card_number;

    public $place_of_issue;

    public $professionalism;

    public $job_title;

    public $multiSteps;

    public $business_sector;

    public $business_facility_name;

    public $business_nature;

    public $business_address;

    public $employment_source_of_fund;

    public $educational_level;

    public $educational_major;

    public $trading_on_behalf;

    public $real_beneficiary_name;

    public $show_beneficiary_name = false;

    public $show_political_position_name;

    public $show_political_position_confirm = false;

    public $politically_exposed_confirm;

    public $politically_person;

    public $political_position;

    public $citizenship_confirmed_at;

    public $upload_type;

    public $electrical_meter_number;

    public $water_meter_number;

    public $front_id;

    public $back_id;

    public $passport;

    public $other_docs;

    public $optional_passport;

    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $source_of_fund_multi_answers = [];

    public $app_verification = 1;

    public $docs_uploaded = false;

    public $docs_saved = false;

    public $id_wise_enabled = false;

    public $app_strength;

    public $stepsStatus = [];

    private $clientFields = [
        'first_name' => 'first_name',
        'last_name' => 'last_name',
        'email' => 'email',
        'user_title_id' => 'user_title_id',
        'marital_status_id' => 'marital_status_id',
        'address' => 'address',
        'citizenship_id' => 'citizenship_id',
        'academic_qualification' => 'academic_qualification',
        'phone' => 'post_code',
        'country_id' => 'country_id',
        'province_id' => 'province_id',
    ];

    private $otherFields = [
        'trading_on_behalf',
        'politically_person',
    ];

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
    }

    public function getProvincesProperty()
    {
        if ($this->country_id) {
            $this->provinces_ids = [];
            $provinces = Province::getTranslatedContent(Province::query()->where('country_id', $this->country_id)->get(), session('locale'));
            $this->provinces_ids = $provinces->pluck('id')->toArray();

            return $provinces;
        }
    }

    public function updatedBusinessCountry()
    {
        $this->business_provinces_ids = Province::getTranslatedContent(Province::query()->where('country_id', $this->business_country)->get(), session('locale'))->toArray();
        $this->employment_data['business_province_id'] = $this->business_provinces_ids;
    }

    /**
     * Override trait's back() to reset upload_type when navigating back to upload-options step.
     */
    public function back(): void
    {
        if ($this->currentStep > 0) {
            if (($this->forms[$this->currentStep - 1] ?? null) == 'upload-options') {
                $this->upload_type = null;
            }
            $this->currentStep--;
            $this->form = $this->forms[$this->currentStep] ?? $this->form;
            $this->fetchStepData($this->currentStep);
        }
    }

    private function initUserValues($user)
    {
        $this->first_name = $user->isAnonymous() ? null : $user->first_name;
        $this->last_name = $user->last_name;
        $this->gender_id = $user->gender_id;
        $this->email = $user->email;
        $this->citizenship_id = $user->citizenship_id;
        $this->city = $user->city;

        $this->user_identity_documents = $this->user->userDocument->map(function ($item) {
            return [
                'type' => $item->type == 'others' ? ($item->type . '-' . $item->id) : $item->type,
                'path' => $item->path,
            ];
        })->pluck('path', 'type')->toArray();

        // step 2  users table
        $this->country_id = $user->country_id;
        $this->address = $this->user->address;
        $this->birthdate = $user->birthdate;

        // step 3 users table
        $phone = explode('-', $this->user->phone);
        $this->post_code = $phone[0] ?? '';
        $this->phone = $phone[1] ?? '';

        $userExtra = $this->user->userExtra;
        $this->user_extra_id = $userExtra ? $userExtra->id : null;

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_identity_documents) > 0) {
            $this->docs_saved = true;
        }

        if ($userExtra) {
            $this->user_title_id = $userExtra->user_title_id;
            $this->first_name_en = $userExtra->first_name_en;
            $this->second_name_en = $userExtra->second_name_en;
            $this->third_name_en = $userExtra->third_name_en;
            $this->last_name_en = $userExtra->last_name_en;
            $this->first_name_ar = $userExtra->first_name_ar;
            $this->second_name_ar = $userExtra->second_name_ar;
            $this->third_name_ar = $userExtra->third_name_ar;
            $this->last_name_ar = $userExtra->last_name_ar;
            $this->passport_number = $userExtra->passport_id;
            $this->expiry_date = $userExtra->expiry_date;
            $this->id_number = $userExtra->id_number;
            $this->job_title = $userExtra->job_title;
            $this->academic_qualification = $userExtra->academic_qualification;
            $this->business_sector = $userExtra->business_sector_id;
            $this->business_facility_name = $userExtra->institution_name;
            $this->business_nature = $userExtra->business_nature;
            $this->business_address = $userExtra->business_address;
            $this->business_country = $userExtra->business_country_id;
            $this->business_province_id = $userExtra->business_province_id;
            $this->business_city = $userExtra->business_city;
            $this->educational_major = $userExtra->educational_major;
            $this->province = $userExtra->province_id;
            $this->marital_status_id = $userExtra->marital_status_id;
            $this->place_of_birth = $userExtra->place_of_birth;
            $this->professionalism = $userExtra->professionalism_id ?? ($this->professionalisms[0]['id'] ?? null);
            $this->employment_source_of_fund = $userExtra->employment_source_of_fund;
            $this->trading_on_behalf = $userExtra->trading_on_behalf;
            $this->show_beneficiary_name = $userExtra->trading_on_behalf ? true : false;
            $this->real_beneficiary_name = $userExtra->real_beneficiary_name;
            $this->show_political_position_name = $userExtra->politically_person == '1' ? true : false;
            $this->show_political_position_confirm = isset($userExtra->politically_person) && $userExtra->politically_person == '0' ? true : false;
            $this->politically_person = $userExtra->politically_person;
            $this->political_position = $userExtra->political_position;
            $this->serial_number = $userExtra->serial_number;
            $this->id_card_number = $userExtra->document_number;
            $this->electrical_meter_number = $userExtra->electrical_meter_number;
            $this->water_meter_number = $userExtra->water_meter_number;
            $this->place_of_issue = $userExtra->place_of_issue;
            $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at ? true : false;

            if ($userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
        }

        $missing = $this->getMissingStrengthForms();

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $this->id_wise_enabled
        );

        $formToStrengthKey = [
            'profile_information' => 'profile_information',
            'employment_information' => 'employment_information',
            'source_of_income' => 'source_of_income',
            'proof_of_identity' => 'documents',
            'terms_and_conditions' => 'terms_and_conditions',
        ];

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength,
            $formToStrengthKey
        );

        $this->fetch($this->currentStep);
    }

    public function fetch($step)
    {
        $form = $this->forms[$step];

        $this->form = $form === 'upload-options'
            ? $form
            : str_replace('-', '_', $form);

        if ($this->form == 'profile_information' || !$this->multiSteps) {
            $this->is_jordanian = ($this->citizenship_id && $this->citizenship_id == $this->joCountryId) && $this->country_id == $this->joCountryId;

            $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId(
                all: !$this->multiSteps
            );

            $this->place_of_birth_countries = collect(resolve(CountryRepositoryInterface::class)->getAllCountries())->pluck('name', 'id')->toArray();

            $this->nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
                all: !$this->multiSteps
            );

            $this->genders = Gender::getGenders()->toArray();

            $this->marital_statuses = MaritalStatus::getStatuses()->toArray();

            $this->userTitles = UserTitle::getTitles()->toArray();
        }

        if ($this->form == 'employment_information' || !$this->multiSteps) {
            $this->professionalisms = Professionalism::getProfessionalisms()->toArray();
            $this->professionalism_titles = Professionalism::$titles[$this->affiliate_website_id];
            if ($this->business_country) {
                $this->business_provinces_ids = Province::getTranslatedContent(Province::query()->where('country_id', $this->business_country)->get(), session('locale'))->toArray();
            }

            $this->employment_data = [
                'business_sector' => BusinessSector::getBusinessSectors()->toArray(),
                'business_country' => Country::getCountries(!$this->multiSteps)->toArray(),
                'business_province_id' => $this->business_provinces_ids ?? [],
            ];

            if (count($this->professionalisms) > 0 && $this->professionalism) {
                $value = $this->professionalism;
                $professionalism = Arr::first($this->professionalisms, function ($x) use ($value) {
                    return $x['id'] == $value;
                });

                $key = $professionalism['key'];
                $this->professionalism_fields = $this->professionalism_titles[$key] ?? [];
            }
        }

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            $this->source_of_fund_questions = [];

            $source_of_fund = SourceOfFundQuestion::getTranslatedContent(
                SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(),
                session('locale')
            );

            foreach ($source_of_fund as $question) {
                $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
                $this->source_of_fund_questions[] = $question->toArray();

                if ($question->type == 'checkbox') {
                    $this->source_of_fund_multi_answers[$question->id] = [];
                }
            }

            // handle user answers
            $user_answers = UserSourceOfFundAnswer::with(['sourceOfFundQuestion'])->where('user_id', $this->user->id)->where(function ($q) {
                $q->whereNotNull('answer_text')->orWhereNotNull('source_of_fund_answer_id');
            })->get()->groupBy('source_of_fund_question_id');

            if ($user_answers?->isNotEmpty()) {
                $init_source_of_fund_answers = [];
                $init_source_of_fund_multi_answers = [];

                foreach ($user_answers as $question_id => $answers) {
                    if (count($answers) == 1 && $answers[0]->sourceOfFundQuestion?->type != 'checkbox') {
                        $key = ($answers[0]['answer_text'] ? 'answer_text' : 'source_of_fund_answer_id');
                        $init_source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];
                    } else {
                        if (!isset($this->source_of_fund_multi_answers[$question_id])) {
                            $this->source_of_fund_multi_answers[$question_id] = [];
                        }

                        foreach ($answers as $answer) {
                            $init_source_of_fund_multi_answers[$question_id][] = (string) $answer['source_of_fund_answer_id'];
                        }
                    }
                }

                $this->source_of_fund_answers = $init_source_of_fund_answers;
                $this->source_of_fund_multi_answers = $init_source_of_fund_multi_answers;
            }

            // to fill the gap for not answered questions
            if ($source_of_fund->count() != $user_answers->count()) {
                $user_not_answered = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->whereNotIn('id', $user_answers->keys())->get();
                foreach ($user_not_answered as $question) {
                    if ($question->type == 'checkbox') {
                        // multiple answers
                        $this->source_of_fund_multi_answers[$question->id] = [];
                    } else {
                        $key = $question->type == 'number' ? 'answer_text' : 'source_of_fund_answer_id';
                        $this->source_of_fund_answers[$key . '-' . $question->id] = null;
                    }
                }
            }
        }

        if ($this->form == 'proof_of_identity') {
            $this->is_jordanian = $this->user?->citizenship_id == $this->joCountryId && $this->user?->country_id == $this->joCountryId;
            $this->user_identity_documents = $this->user->userDocument->pluck('path', 'type')->toArray();
        }
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-profile-jsc');
    }

    public function mount(User $user, $multiSteps = true)
    {
        $this->id_wise_enabled = (bool) affiliate_config_key('idwise_enabled', 'jo');
        $this->multiSteps = $multiSteps;
        $this->user = $user;

        $this->joCountryId = Country::query()->where('country_code', 'JO')->value('id');
        $this->affiliate_website_id = $user->application?->affiliate_website_id;
        $this->app_strength = Application::getApplicationStrength($this->user);

        if (!in_array(auth()->user()?->role?->name, Role::$client_roles)
            && (auth()->user()?->cannot('edit-manage_application')
                || (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && !$user->application->canBeEditable()))
        ) {
            $this->app_verification = 0;
        }

        $this->forms = [
            'profile_information',
            'employment_information',
            'source_of_income',
            'proof_of_identity',
            'terms_and_conditions',
        ];

        if ($this->id_wise_enabled && $multiSteps) {
            // add upload options form after source of income
            array_splice($this->forms, 3, 0, 'upload-options');
        }

        $source_of_fund = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->pluck('id')->toArray();
        $del_val = 'source_of_income';
        if (!$source_of_fund) {
            if ($key = array_search($del_val, $this->forms)) {
                array_splice($this->forms, $key, 1);
            }
        }

        if (has_mobile_token()) {
            $this->forms = array_values(
                collect($this->forms)
                    ->reject(fn ($form) => in_array($form, [
                        'proof_of_identity',
                        'upload-options',
                    ]))->toArray()
            );
        }

        $this->form = $this->forms[$this->currentStep];
        $this->numberOfSteps = count($this->forms);

        // step 1  users table
        $this->initUserValues($user);
    }

    public function updatedProfessionalism($value)
    {
        if (isset($this->user->userExtra->professionalism_id)) {
            // map it with professionalisms array start from 0 and values received from 1
            $key = $this->user->userExtra->professionalism_id - 1;
            $old_prof_titles = $this->professionalism_titles[$this->professionalisms[$key]['key']];

            if ($old_prof_titles) {
                foreach ($old_prof_titles as $old_prof_key => $old_prof_title) {
                    $this->$old_prof_key = null;
                }
            }
        }

        $key = Arr::first($this->professionalisms, function ($x) use ($value) {
            return $x['id'] == $value;
        })['key'];

        $this->professionalism_fields = $this->professionalism_titles[$key] ?? [];
    }

    public function updatedPoliticallyPerson()
    {
        if (isset($this->politically_person) && $this->politically_person == '0') {
            $this->show_political_position_name = false;
            $this->show_political_position_confirm = true;
        } else {
            $this->show_political_position_name = true;
            $this->show_political_position_confirm = false;
        }
    }

    public function updatedTradingOnBehalf()
    {
        if ($this->trading_on_behalf == '1') {
            $this->show_beneficiary_name = true;
        } else {
            $this->show_beneficiary_name = false;
            $this->real_beneficiary_name = null;
        }
    }

    public function store()
    {
        $newNamesArray = [];

        if (($this->source_of_fund_answers || !$this->multiSteps) && is_array($this->source_of_fund_multi_answers)) {
            $this->source_of_fund_multi_answers = array_filter(
                $this->source_of_fund_multi_answers,
                function ($value) {
                    if (is_array($value)) {
                        return true;
                    }

                    return $value !== '' && $value !== null;
                }
            );

            foreach ($this->source_of_fund_multi_answers as $question_id => $answer) {
                if (is_array($answer)) {
                    $this->source_of_fund_multi_answers[$question_id] = array_filter(
                        $answer,
                        function ($value) {
                            return $value !== '' && $value !== null;
                        }
                    );
                }
            }
        }

        $previewNames = [
            'source_of_fund_multi_answers.1' => trans('content.source_of_the_funds'),
            'source_of_fund_multi_answers.5' => trans('content.purpose_of_investment'),
        ];

        $params = $this->stepRules();

        $matchedValue = array_intersect(array_keys($params), array_keys($previewNames));
        if (!empty($matchedValue)) {
            foreach ($matchedValue as $value) {
                $newNamesArray[$value] = $previewNames[$value];
            }
        }

        $this->validate($params, $newNamesArray);

        $user = $this->user;

        $user->first_name = $this->first_name;
        $user->last_name = $this->last_name;
        $user->gender_id = $this->gender_id;
        $user->citizenship_id = $this->citizenship_id ?? null;
        $user->email = $this->email;
        $user->address = $this->address;
        $user->phone = implode('-', [$this->post_code, $this->phone]);
        $user->birthdate = $this->birthdate;
        $user->country_id = $this->country_id;
        $user->city = $this->city;

        if (trim($this->password) != '') {
            $user->password = bcrypt($this->password);
            $user->passwords()->create(['password' => $user->password]);

            try {
                // notify CS department
                $cs_role = Role::roleAffiliateBased('jr-customer-service');
                if ($cs_role->department_email) {
                    Mail::to($cs_role->department_email)->locale('en')->send(new ChangePasswordNotifyCS($user));
                }
            } catch (Exception $e) {
            }
        }

        $user->save();

        // update the metatrader account information with the new data
        dispatch(new UpdateMtAccountInfoJob([
            'name' => $user->getUserHolderName(),
            'email' => $user->email,
            'phone' => $user->phone,
            'country_id' => $user->country_id,
            'city' => $user->city,
            'address' => $user->address,
            'company' => $user->application->company?->lei_number,
        ], $user->application));

        // update user jscs extra attributes
        $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);

        $userExtra->user_title_id = $this->user_title_id;
        $userExtra->first_name_en = $this->first_name_en;
        $userExtra->second_name_en = $this->second_name_en;
        $userExtra->third_name_en = $this->third_name_en;
        $userExtra->last_name_en = $this->last_name_en;
        $userExtra->first_name_ar = $this->first_name_ar;
        $userExtra->second_name_ar = $this->second_name_ar;
        $userExtra->third_name_ar = $this->third_name_ar;
        $userExtra->last_name_ar = $this->last_name_ar;
        $userExtra->job_title = $this->job_title;
        $userExtra->marital_status_id = $this->marital_status_id;
        $userExtra->place_of_birth = $this->place_of_birth;
        $userExtra->professionalism_id = $this->professionalism;
        $userExtra->academic_qualification = $this->academic_qualification;
        $userExtra->business_sector_id = !empty($this->business_sector) ? $this->business_sector : null;
        $userExtra->institution_name = $this->business_facility_name;
        $userExtra->business_nature = $this->business_nature;
        $userExtra->business_address = $this->business_address;
        $userExtra->educational_major = !empty($this->educational_major) ? $this->educational_major : null;
        $userExtra->province_id = !empty($this->province) ? $this->province : null;
        $userExtra->electrical_meter_number = $this->electrical_meter_number;
        $userExtra->water_meter_number = $this->water_meter_number;
        $userExtra->business_country_id = !empty($this->business_country) ? $this->business_country : null;
        $userExtra->business_province_id = !empty($this->business_province_id) ? $this->business_province_id : null;
        $userExtra->business_city = !empty($this->business_city) ? $this->business_city : null;
        $userExtra->employment_source_of_fund = $this->employment_source_of_fund;
        if ($this->citizenship_id != $this->joCountryId) {
            $userExtra->passport_id = $this->passport_number;
        }
        if ($this->expiry_date) {
            $userExtra->expiry_date = $this->expiry_date;
        }
        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            $userExtra->trading_on_behalf = $this->trading_on_behalf;
            $userExtra->real_beneficiary_name = $this->real_beneficiary_name;
            $userExtra->politically_person = $this->politically_person;
            $userExtra->political_position = $this->political_position;
            $userExtra->place_of_issue = $this->place_of_issue;
            $userExtra->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
        }
        $userExtra->id_number = $this->citizenship_id == $this->joCountryId ? $this->id_number : null;
        $userExtra->serial_number = $this->citizenship_id != $this->joCountryId ? $this->serial_number : null;
        $userExtra->document_number = $this->id_card_number;
        $userExtra->save();

        $this->user_extra_id = $userExtra->id;

        $required_fields = [];
        foreach ($this->clientFields as $ckey => $value) {
            if (array_key_exists($ckey, $userExtra->toArray())) {
                if ($userExtra[$ckey] != null) {
                    $required_fields[] = $ckey;
                }
            } elseif (array_key_exists($ckey, $user->toArray())) {
                if ($user[$ckey] != null) {
                    $required_fields[] = $ckey;
                }
            }
        }

        $other_fields = [];
        foreach ($this->otherFields as $otherField) {
            if (array_key_exists($otherField, $userExtra->toArray())) {
                if ($userExtra[$otherField] != null) {
                    $other_fields[] = $otherField;
                }
            }
        }

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            if ($this->source_of_fund_answers) {
                foreach ($this->source_of_fund_answers as $key => $value) {
                    $answer = explode('-', $key);
                    if ($value != null) {
                        $to_insert = [
                            'source_of_fund_question_id' => $answer[1],
                            $answer[0] => $value ?: null,
                        ];
                        $user->userSourceOfFundAnswers()->updateOrCreate([
                            'source_of_fund_question_id' => $answer[1],
                        ], $to_insert);
                    } else {
                        $user->userSourceOfFundAnswers()->where('source_of_fund_question_id', $answer[1])->delete();
                    }
                }
            }

            // for multi-answers
            if ($this->source_of_fund_multi_answers) {
                foreach ($this->source_of_fund_multi_answers as $question_id => $answers) {
                    $answers = array_filter($answers);
                    if ($answers) {
                        $user->userSourceOfFundAnswers()->where('source_of_fund_question_id', $question_id)->whereNotIn('source_of_fund_answer_id', (array) $answers)->delete();
                    }

                    foreach ($answers as $answer) {
                        if ($answer) {
                            $to_insert = [
                                'source_of_fund_question_id' => $question_id,
                                'source_of_fund_answer_id' => $answer,
                            ];
                            $user->userSourceOfFundAnswers()->firstOrCreate($to_insert);
                        }
                    }
                }
            }

            if ($this->source_of_fund_answers) {
                if (count(array_merge($this->source_of_fund_answers, $this->source_of_fund_multi_answers)) != count($this->source_of_fund_questions)) {
                    $answers_data = false;
                }
            }
            if ($user->userSourceOfFundAnswers()->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('source_of_income', $this->user);
            }
        }

        if ($this->professionalism && !$this->multiSteps) {
            $value = $this->professionalism;
            $professionalism = Arr::first($this->professionalisms, function ($x) use ($value) {
                return $x['id'] == $value;
            });

            $key = $professionalism['key'];
            $this->professionalism_fields = $this->professionalism_titles[$key] ?? [];
            $answers = 0;
            foreach ($this->professionalism_fields as $key => $professionalism_field) {
                if ($this->$key) {
                    $answers++;
                }
            }
        }

        if ($userExtra->professionalism_id) {
            $this->markStepCompleted();
            Application::updateApplicationStrength('employment_information', $this->user);
        }

        if (!$this->multiSteps) {
            if ($this->checkRequiredFields($this->form)) {
                $this->markStepCompleted();
                // update strength after check required fields
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
            } else {
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user, '0.5');
            }
        } else {
            $this->markStepCompleted();
            Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
        }

        if ($this->form == 'proof_of_identity' || !$this->multiSteps) {
            if ($this->front_id) {
                $path = $this->storeFile($this->front_id, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'type' => 'id_card_1',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_identity_documents['id_card_1'] = $path;
            }

            if ($this->back_id) {
                $path = $this->storeFile($this->back_id, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'id_card_2',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['id_card_2'] = $path;
            }

            if ($this->residence) {
                $path = $this->storeFile($this->residence, 'storage/user-documents');

                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'utility_bill',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['utility_bill'] = $path;
            }

            if ($this->passport) {
                $path = $this->storeFile($this->passport, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'passport',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['passport'] = $path;
            }

            if ($this->optional_passport) {
                $path = $this->storeFile($this->optional_passport, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'passport_2',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['passport_2'] = $path;
            }

            if ($this->other_docs) {
                $path = $this->storeFile($this->other_docs, 'storage/user-documents');
                UserDocument::query()->create([
                    'user_id' => $user->id,
                    'path' => $path,
                    'type' => 'others',
                ]);
            }

            // check if user or admin upload all document
            if ($this->citizenship_id == $this->joCountryId && $this->country_id == $this->joCountryId) {
                $required_documents = [
                    'id_card_1',
                ];

                if (!$this->id_wise_enabled) {
                    $required_documents[] = 'id_card_2';
                }

                // return true if all required documents is uploaded
                if (!array_diff_key(array_flip($required_documents), $this->user_identity_documents)) {
                    Application::updateApplicationStrength('documents->' . $user->id, $user);
                }
            } else {
                $required_documents = [
                    '1' => [
                        'passport',
                        'utility_bill',
                    ],
                    '2' => [
                        'id_card_1',
                        'id_card_2',
                        'utility_bill',
                    ],
                ];

                foreach ($required_documents as $item) {
                    if (!array_diff_key(array_flip($item), $this->user_identity_documents)) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('documents->' . $user->id, $user);
                    }
                }
            }
        }

        if ($this->form == 'terms_and_conditions' || (!$this->multiSteps)) {
            if (isset($userExtra->trading_on_behalf, $userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }
        }

        UserProfileInformationUpdated::dispatch($this->user->application);

    }

    public function checkRequiredFields($form)
    {
        $this->multiSteps = true;
        $form_inputs = $this->stepRules($form);
        $form_required_fields = [];
        $count = 0;

        foreach ($form_inputs as $form_input_name => $form_input_rules) {
            //  excluded_keys
            $excluded_keys = [
                'post_code',
            ];

            // matching keys with db
            $keys = [
                'country' => 'country_id',
                'birthdate' => 'birthdate',
            ];

            if (!in_array($form_input_name, $excluded_keys)) {
                if (is_array($form_input_rules)) {
                    if (in_array('required', $form_input_rules)) {
                        $form_required_fields[] = $form_input_name;
                    }
                } elseif (!$form_input_name instanceof ConditionalRules && str()->contains($form_input_rules, 'required')) {
                    $form_required_fields[] = $form_input_name;
                }
            }
        }

        foreach ($form_required_fields as $form_required_field) {
            $form_mapping_field = $keys[$form_required_field] ?? $form_required_field;

            if (!empty($this->$form_required_field) || !empty($this->$form_mapping_field) &&
                ($this->user->$form_mapping_field ||
                    $this->user->userExtra?->$form_mapping_field ||
                    isset($this->company?->$form_mapping_field) ||
                    isset($this->user?->companyHolder?->$form_mapping_field) ||
                    isset($this->user->companyHolder?->companyHoldersOwnersExtra?->$form_mapping_field))) {
                $count++;
            }
        }

        $this->multiSteps = false;

        return $count >= count($form_required_fields);
    }

    public function uploadOptions($type = 'scan_qr')
    {
        $this->upload_type = $type;

        $this->next();
    }

    private function stepRules($form = null)
    {
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        // rules based steps
        $rules = [
            'profile_information' => [
                'user_title_id' => 'nullable|exists:user_titles,id,deleted_at,NULL',
                'first_name' => 'required|string|max:191',
                'last_name' => 'required|string|max:191',
                'first_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'second_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'third_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'last_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'first_name_ar' => ['nullable', 'string', 'max:191', new ArabicAlphaDash(), new WithoutNumbers()],
                'second_name_ar' => ['nullable', 'string', 'max:191', new ArabicAlphaDash(), new WithoutNumbers()],
                'third_name_ar' => ['nullable', 'string', 'max:191', new ArabicAlphaDash(), new WithoutNumbers()],
                'last_name_ar' => ['nullable', 'string', 'max:191', new ArabicAlphaDash(), new WithoutNumbers()],
                'phone' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'gender_id' => 'required|exists:genders,id,deleted_at,NULL',
                'post_code' => 'nullable|numeric',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'marital_status_id' => 'nullable|exists:marital_statuses,id,deleted_at,NULL',
                'country_id' => [
                    'required',
                    'numeric',
                    'exists:countries,id,deleted_at,NULL',
                    new AcceptedRegulationCountry(application: $this->user->application),
                ],
                'citizenship_id' => [
                    'nullable',
                    'numeric',
                    'exists:countries,id,deleted_at,NULL',
                    new AcceptedRegulationCountry(application: $this->user->application),
                    Rule::requiredIf($this->multiSteps)
                ],
                'city' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'province' => 'nullable|exists:provinces,id,deleted_at,NULL|in:' . implode(',', (array) $this->provinces_ids),
                'address' => 'nullable|string|max:191',
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'academic_qualification' => 'nullable|string|max:191',
                'id_card_number' => 'nullable|unique:user_extras,document_number,' . $this->user_extra_id . ',id,deleted_at,NULL',
                'electrical_meter_number' => 'nullable|numeric',
                'water_meter_number' => 'nullable|string|max:191',
                'place_of_issue' => 'nullable|string|max:191',
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years|' . Rule::requiredIf($this->multiSteps),
                'place_of_birth' => 'nullable|exists:countries,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'employment_information' => [
                'professionalism' => 'nullable|exists:professionalisms,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'source_of_income' => [
                'source_of_fund_answers.*' => 'nullable',
            ],
            'upload-options' => [
                'upload_type' => $this->id_wise_enabled && $this->multiSteps && !array_key_exists('id_card_1', $this->user_identity_documents) && !array_key_exists('id_card_2', $this->user_identity_documents) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'proof_of_identity' => [
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled && $this->multiSteps
                            && ($this->citizenship_id == $this->joCountryId && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents)))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents))
                    ),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled && $this->multiSteps
                            && (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents))
                            && ($this->citizenship_id == $this->joCountryId && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents)))
                    ),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled && $this->multiSteps
                            && ($this->citizenship_id != $this->joCountryId)
                            && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents) || (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents)))
                    ),
                'optional_passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'id_number' => [
                    'nullable',
                    'unique:user_extras,id_number,' . $this->user_extra_id . ',id,deleted_at,NULL',
                    Rule::requiredIf(!$this->id_wise_enabled && $this->citizenship_id == $this->joCountryId),
                ],
                'id_card_number' => Rule::when(
                    !$this->id_wise_enabled &&
                        $this->citizenship_id != $this->joCountryId &&
                        array_key_exists('id_card_1', $this->user_identity_documents)
                        && array_key_exists('id_card_2', $this->user_identity_documents)
                        || ($this->citizenship_id != $this->joCountryId && $this->front_id && $this->back_id),
                    'required_without:serial_number'
                ),
                'serial_number' => Rule::when(
                    !$this->id_wise_enabled &&
                        $this->citizenship_id != $this->joCountryId &&
                        array_key_exists('id_card_1', $this->user_identity_documents)
                        && array_key_exists('id_card_2', $this->user_identity_documents)
                        || ($this->citizenship_id != $this->joCountryId && $this->front_id && $this->back_id),
                    'required_without:id_card_number'
                ),
                'passport_number' => 'nullable|unique:user_extras,passport_id,' . $this->user_extra_id . ',id,deleted_at,NULL|max:10|'
                    . Rule::requiredIf(!$this->id_wise_enabled && $this->citizenship_id != $this->joCountryId),
                'residence' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        $this->multiSteps
                            && (!$this->residence && !array_key_exists('utility_bill', $this->user_identity_documents) && $this->user->userCitizenship?->country_code != 'TH')
                            && (($this->user->citizenship_id && $this->user?->citizenship_id != $this->joCountryId) || $this->user?->country_id != $this->joCountryId)
                    ),
            ],
            'terms_and_conditions' => [
                'citizenship_confirmed_at' => [
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
                'politically_person' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'trading_on_behalf' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'real_beneficiary_name' => 'nullable|' . Rule::requiredIf($this->trading_on_behalf == '1'),
                'political_position' => 'nullable|' . Rule::requiredIf($this->politically_person == '1'),
                'politically_exposed_confirm' => 'nullable',
            ],
            'other_docs' => [
                'other_docs' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            ],
        ];

        if ($this->multiSteps || $this->user->application->approved == Application::APPROVED) {
            foreach ($this->clientFields as $ckey => $clientField) {
                foreach ($rules as $key => $rule) {
                    if (array_key_exists($clientField, $rule)) {
                        $r = $rules[$key][$clientField];
                        if (is_array($r)) {
                            $r[] = 'required';
                        } else {
                            $r .= '|required';
                        }
                    }
                }
            }
        }

        if ($this->form == 'employment_information') {
            foreach ($this->professionalism_fields as $key => $field) {
                $rules['employment_information'][$key] = ($field['is_required'] ? 'required' : 'nullable') . '|max:191' . ($key == 'business_province_id' && $this->business_provinces_ids ? '|in:' . implode(',', Arr::pluck($this->business_provinces_ids, 'id')) : null);
            }

            foreach ($this->professionalism_titles as $fields) {
                foreach ($fields as $key => $value) {
                    if (!array_key_exists($key, $this->professionalism_fields)) {
                        $this->$key = null;
                    }
                }
            }
        }

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] = null;
                    if ($question['is_required']) {
                        $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] .= 'required|';
                    }

                    # remove false values from request
                    if ($this->source_of_fund_multi_answers) {
                        foreach ($this->source_of_fund_multi_answers as $question_id => $answers) {
                            $this->source_of_fund_multi_answers[$question_id] = array_values(array_filter($answers, function ($answer) {
                                return $answer !== false && $answer !== '' && $answer !== null;
                            }));
                        }
                    }

                    $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] .= 'exists:source_of_fund_answers,id,deleted_at,NULL';
                } else {
                    $variable_name = 'source_of_fund_answers.' . ($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-') . $question['id'];
                    $rules_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rules_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rules_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric|min:1';
                    }
                    $rules['source_of_income'][$variable_name] = $rules_text;
                }
            }
        }

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['terms_and_conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];
            $rules[] = [
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL',
                'expiry_date' => ['nullable', 'date_format:Y-m-d', new ValidExpiryDate()],
            ];

            foreach ($rules as $rule) {
                foreach ($rule as $key => $value) {
                    $oneStepRules[$key] = $value;
                }
            }

            return $oneStepRules;
        }

        return $rules[$this->form];
    }

    public function isJordanian()
    {
        $this->is_jordanian = $this->citizenship_id == $this->joCountryId && $this->country_id == $this->joCountryId;
    }
}
