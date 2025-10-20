<?php

namespace App\Http\Components;

use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Throwable;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Models\Province;
use App\Models\OrderType;
use App\Models\UserExtra;
use App\Models\UserTitle;
use App\Rules\UniquePhone;
use App\Models\Application;
use Illuminate\Support\Arr;
use App\Models\UserDocument;
use App\Models\MaritalStatus;
use App\Models\TemporaryData;
use App\Rules\StrongPassword;
use App\Rules\WithoutNumbers;
use App\Models\BusinessSector;
use App\Rules\ArabicAlphaDash;
use App\Rules\UnsignedInteger;
use App\Rules\ValidExpiryDate;
use App\Models\Professionalism;
use Illuminate\Validation\Rule;
use App\Traits\ManafIntegration;
use App\Libraries\Manaf\Customers;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNofityCS;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Rules\EnglishAlphaNumberDash;
use App\Traits\WithCustomFileUploads;
use App\Models\UserSourceOfFundAnswer;
use App\Rules\AcceptedRegulationCountry;
use App\Traits\RedirectsImpersonationUser;
use Illuminate\Validation\ConditionalRules;
use App\Mail\UserInformationUpdatedCompliance;

/*
Account type: Individual && Agent
Entities: JSC
*/
class KycProfileJsc extends Component
{
    use WithCustomFileUploads;
    use ManafIntegration;
    use RedirectsImpersonationUser;

    public $currentStep = 0;

    public $last_step_fetched = 0;

    public $numberOfSteps = 5;

    public $form;

    public $forms;

    public $user;

    public $password = '';

    public $userTitles;

    public $countries;

    public $nationalities;

    public $genders;

    public $marital_statuses;

    public $user_extra_id;

    public $professionalisms;

    public $professionalism_titels;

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

    public $ignored_proof_residence_ctes = [];

    public $show_residence = true;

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

    public $is_dirty = false;

    public $shouldCreatePendingOrder = false;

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

    public function next()
    {
        $this->redirectIfNotAllowed();

        $this->store();

        if ($this->currentStep < $this->numberOfSteps) {
            $this->currentStep++;
            $this->form = $this->forms[$this->currentStep];
            $this->fetech();
        }
    }

    public function back()
    {
        if ($this->currentStep > 0) {
            if ($this->forms[$this->currentStep - 1] == 'upload-options') {
                $this->upload_type = null;
            }
            $this->currentStep--;
            $this->form = $this->forms[$this->currentStep];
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
            $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at;

            if ($userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = '1';
            } else {
                $this->politically_exposed_confirm = false;
            }
        }

        $this->fetech();
    }

    public function fetech()
    {
        if ($this->user->userCitizenship) {
            $this->updatedCitizinship($this->user->userCitizenship->id);
        }

        // fetch data based on step
        if ($this->currentStep == $this->last_step_fetched || !$this->multiSteps) {
            // to prevent fetching same data every form

            if ($this->form == 'personal_information' || !$this->multiSteps) {
                $this->is_jordanian = ($this->citizenship_id && $this->citizenship_id == $this->joCountryId) && $this->country_id == $this->joCountryId;

                $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId(
                    all: !$this->multiSteps
                );

                $this->nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
                    all: !$this->multiSteps
                );

                $this->genders = Gender::getGenders()->toArray();
                $this->marital_statuses = MaritalStatus::getStatuses()->toArray();
                $this->userTitles = UserTitle::getTitles()->toArray();
            }

            if ($this->form == 'employment_information' || !$this->multiSteps) {
                $this->professionalisms = Professionalism::getProfessionalisms()->toArray();
                $this->professionalism_titels = Professionalism::$titles[$this->affiliate_website_id];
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
                    $this->professionalism_fields = $this->professionalism_titels[$key] ?? [];
                }
            }

            if ($this->form == 'source_of_income' || !$this->multiSteps) {
                // get row data each question and their answers
                $source_of_fund = SourceOfFundQuestion::getTranslatedContent(SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(), session('locale'));
                foreach ($source_of_fund as $question) {
                    $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
                    $this->source_of_fund_questions[] = $question->toArray();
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
                            foreach ($answers as $answer) {
                                $init_source_of_fund_multi_answers[$question_id][$answer['source_of_fund_answer_id']] = $answer['source_of_fund_answer_id'];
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
                            $this->source_of_fund_multi_answers[$question->id][] = null;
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

                // emit if mobile
            }

            $this->last_step_fetched++;
        }
    }

    public function render()
    {
        $this->dispatchBrowserEvent('DocumentReady');

        return view('components.kyc-profile-jsc');
    }

    public function mount(User $user, $multiSteps = true)
    {
        $this->id_wise_enabled = current_affiliate_config_key('id_wise', 'jo');
        $this->multiSteps = $multiSteps;
        $this->user = $user;

        $this->joCountryId = Country::query()->where('country_code', 'JO')->value('id');
        $this->affiliate_website_id = $user->application->affiliate_website_id;
        $this->ignored_proof_residence_ctes = UserDocument::$ignored_proof_residence_ctes;

        if (!in_array(auth()->user()?->role?->name, Role::$client_roles)
            && (auth()->user()?->cannot('edit-manage_application')
                || (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && !$user->application->canBeEditable()))
        ) {
            $this->app_verification = 0;
        }

        $this->forms = [
            'personal_information',
            'employment_information',
            'source_of_income',
            'proof_of_identity',
            'term_and_condations',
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
            $old_prof_titles = $this->professionalism_titels[$this->professionalisms[$key]['key']];

            if ($old_prof_titles) {
                foreach ($old_prof_titles as $old_prof_key => $old_prof_title) {
                    $this->$old_prof_key = null;
                }
            }
        }

        $key = Arr::first($this->professionalisms, function ($x) use ($value) {
            return $x['id'] == $value;
        })['key'];

        $this->professionalism_fields = $this->professionalism_titels[$key] ?? [];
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

        if ($this->source_of_fund_answers || !$this->multiSteps) {
            $this->source_of_fund_multi_answers = array_filter($this->source_of_fund_multi_answers);
            foreach ($this->source_of_fund_multi_answers as $question_id => $answer) {
                $this->source_of_fund_multi_answers[$question_id] = array_filter($answer);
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
                    Mail::to($cs_role->department_email)->locale('en')->send(new ChangePasswordNofityCS($user));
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
        if ($this->form == 'term_and_condations' || !$this->multiSteps) {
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
                Application::updateApplicationStrength('source_of_income', $this->user);
            }
        }

        if ($this->professionalism && !$this->multiSteps) {
            $value = $this->professionalism;
            $professionalism = Arr::first($this->professionalisms, function ($x) use ($value) {
                return $x['id'] == $value;
            });

            $key = $professionalism['key'];
            $this->professionalism_fields = $this->professionalism_titels[$key] ?? [];
            $answers = 0;
            foreach ($this->professionalism_fields as $key => $professionalism_field) {
                if ($this->$key) {
                    $answers++;
                }
            }
        }

        if ($userExtra->professionalism_id) {
            Application::updateApplicationStrength('employment_information', $this->user);
        }

        if (!$this->multiSteps) {
            if ($this->checkRequiredFields($this->form)) {
                // update strength after check required fields
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
            } else {
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user, '0.5');
            }
        } else {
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
                    // re fill required docs
                    if (in_array($this->user->userCitizenship?->country_code, ['TH'])) {
                        if (($key = array_search('id_card_2', $item)) !== false) {
                            unset($item[$key]);
                        }
                        if (($key = array_search('utility_bill', $item)) !== false) {
                            unset($item[$key]);
                        }
                    }

                    if (!array_diff_key(array_flip($item), $this->user_identity_documents)) {
                        Application::updateApplicationStrength('documents->' . $user->id, $user);
                    }
                }
            }
        }

        if ($this->form == 'term_and_condations' || (!$this->multiSteps)) {
            if (isset($userExtra->trading_on_behalf, $userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }
        }
    }

    public function submit()
    {
        if (!$this->is_dirty && $this->user->can('completed-account')) {
            if (auth()->user()?->can('access-user-account')) {
                if (has_mobile_token()) {
                    session()->flash('info', trans('content.updated_successfully'));

                    return;
                }

                return redirect(route('dashboard'));
            }

            session()->flash('info', trans('content.updated_successfully'));

            $this->submitManaf($this->user);

            $this->clearTemp();

            return redirect()->route('manage-applications.show', [$this->user->application_id, 'application-information']);
        }

        if ($this->user->can('approved-account') && $this->shouldCreatePendingOrder) {
            $this->storePendingOrder();

            if (auth()->user()?->can('access-user-account')) {
                if (has_mobile_token()) {
                    return;
                }

                return redirect(route('dashboard'));
            }

            session()->flash('info', trans('content.your_changes_has_been_submitted_successfully'));

            $this->clearTemp();

            return redirect()->route('manage-applications.show', [$this->user->application_id, 'application-information']);
        } else {
            $this->store();

            $user = $this->user;

            session()->flash('success', trans('content.profile_info_updated_successfully'));

            $this->submitManaf($user);

            $this->clearTemp();

            if (in_array(auth()->user()?->role?->name, Role::$client_roles)) {
                if (has_mobile_token()) {
                    $this->dispatchBrowserEvent('onboardingCompleted');

                    return;
                }

                return redirect()->route('dashboard');
            }

            return redirect()->route('manage-applications.show', [$user->application_id, 'application-information']);
        }
    }

    private function submitManaf($user)
    {
        if ($user->application->isEligibleForManaf()) {
            if ($user->application?->manafApplication) {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $user->application,
                    method: 'update',
                    determine_by_method: true
                );
            } else {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $user->application,
                    method: 'insert',
                    determine_by_method: true
                );
            }
        }
    }

    private function storePendingOrder(): void
    {
        $params = $this->stepRules();

        $this->validate($params);

        if ($this->citizenship_id == $this->joCountryId) {
            $this->id_number = $this->id_number;
            $this->serial_number = null;
        } else {
            $this->id_number = null;
            $this->serial_number = $this->serial_number;
        }

        $compliance_role = Role::assigneeBasedWorkflow('order', 'update_profile_information', $this->affiliate_website_id);

        $update_profile_information_order = OrderType::query()->where('key', 'update_profile_information')->first();

        $order = Order::query()->updateOrCreate([
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'order_type_id' => $update_profile_information_order->id,
            'status' => Order::STATUS_PENDING,
        ], [
            'role_id' => $compliance_role->id,
            'executed_by' => auth()->user()->id,
            'ip_address' => ip_address(),
        ]);

        $notRequiredKeys = [
            'currentStep',
            'multiSteps',
            'forms',
            'form',
            'numberOfSteps',
            'last_step_fetched',
            'user',
            'password',
            'password_confirmation',
            'userTitles',
            'countries',
            'genders',
            'marital_statuses',
            'user_extra_id',
            'professionalisms',
            'professionalism_titels',
            'employment_data',
            'affiliate_website_id',
            'joCountryId',
            'professionalism_fields',
            'provinces_ids',
            'app_verification',
            'id_wise_enabled',
            'docs_uploaded',
            'docs_saved',
            'optional_passport',
            'other_docs',
            'source_of_fund_questions',
            'user_identity_documents',
            'residence',
            'front_id',
            'back_id',
            'optional_passport',
            'other_docs',
            'ignored_proof_residence_ctes',
            'business_provinces_ids',
            'is_jordanian',
            'nationalities'
        ];

        $new_documents = $old_documents = $old_source_of_fund = $new_source_of_fund = [];

        if ($this->residence) {
            $file_name = $this->storeFile($this->residence, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $residence = $this->user_identity_documents['utility_bill'] ?? null;
            $old_documents['user_documents']['utility_bill'] = $residence;
            $new_documents['user_documents']['utility_bill'] = $path;
        }

        if ($this->front_id) {
            $file_name = $this->storeFile($this->front_id, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $front_id = $this->user_identity_documents['id_card_1'] ?? null;
            $old_documents['user_documents']['id_card_1'] = $front_id;
            $new_documents['user_documents']['id_card_1'] = $path;
        }

        if ($this->back_id) {
            $file_name = $this->storeFile($this->back_id, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $back_id = $this->user_identity_documents['id_card_2'] ?? null;
            $old_documents['user_documents']['id_card_2'] = $back_id;
            $new_documents['user_documents']['id_card_2'] = $path;
        }

        if ($this->optional_passport) {
            $file_name = $this->storeFile($this->optional_passport, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $optional_passport = $this->user_identity_documents['passport_2'] ?? null;
            $old_documents['user_documents']['passport_2'] = $optional_passport;
            $new_documents['user_documents']['passport_2'] = $path;
        }

        if ($this->passport) {
            $file_name = $this->storeFile($this->passport, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $passport = $this->user_identity_documents['passport'] ?? null;
            $old_documents['user_documents']['passport'] = $passport;
            $new_documents['user_documents']['passport'] = $path;
        }

        if ($this->other_docs) {
            $file_name = $this->storeFile($this->other_docs, 'storage/user-documents');
            $path = explode('/', $file_name);
            $path = end($path);
            $other_docs = $this->user_identity_documents['others'] ?? null;
            $old_documents['user_documents']['others'] = $other_docs;
            $new_documents['user_documents']['others'] = $path;
        }

        $new = $this->except($notRequiredKeys);
        $new['phone'] = implode('-', [$new['post_code'], $new['phone']]);

        $this->initUserValues($this->user);

        $old = $this->except($notRequiredKeys);

        $old['phone'] = implode('-', [$old['post_code'], $old['phone']]);

        $notRequiredKeys[] = 'post_code';

        unset($old['post_code'], $new['post_code']);

        if ($this->source_of_fund_answers) {
            $old_source_of_fund['source_of_fund_answers'] = $old['source_of_fund_answers'];
            $new_source_of_fund['source_of_fund_answers'] = $new['source_of_fund_answers'];
        }

        $multiple_questions = $this->user->userSourceOfFundAnswers()
            ->select('source_of_fund_question_id', 'source_of_fund_answer_id')
            ->whereHas('sourceOfFundQuestion', function ($q) {
                $q->where('type', 'checkbox');
            })->get();

        $result = [];
        foreach ($multiple_questions as $q) {
            $result[$q->source_of_fund_question_id][$q->source_of_fund_answer_id] = $q->source_of_fund_answer_id;
        }
        $result = collect($result);

        if ($this->source_of_fund_multi_answers) {
            foreach ($new['source_of_fund_multi_answers'] as $question_Id => $answers) {
                $new_source_of_fund['source_of_fund_multi_answers'][$question_Id] = array_filter($answers);
            }

            foreach ($result as $question_Id => $answers) {
                $isSameAnswers = array_diff($answers, $new_source_of_fund['source_of_fund_multi_answers'][$question_Id]);
                $old_source_of_fund['source_of_fund_multi_answers'][$question_Id] = collect($answers)
                    ->when(!blank($isSameAnswers), function ($collection) use ($new_source_of_fund, $question_Id) {
                        return $collection->filter(fn ($answer) => !in_array($answer, $new_source_of_fund['source_of_fund_multi_answers'][$question_Id]));
                    })->toArray();
            }
        }

        if ($new_source_of_fund !== $old_source_of_fund) {
            $table_name = 'source_of_income';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $this->user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $this->user->id;
            $temp_data->application_id = $this->user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = ip_address() ?? null;
            $temp_data->order_id = $order->id;

            $old_diff = $new_diff = [];

            foreach ($old_source_of_fund as $key => $values) {
                if ($key == 'source_of_fund_multi_answers') {
                    foreach ($values as $question_id => $answers) {
                        $oldValue = array_values(array_filter($answers));
                        $newValue = array_values(array_filter($new_source_of_fund[$key][$question_id]));

                        if ($oldValue == $newValue) {
                            continue;
                        }

                        if (!blank($oldValue)) {
                            $old_diff[$key][$question_id] = $oldValue;
                        }

                        if (!blank($newValue)) {
                            $new_diff[$key][$question_id] = $newValue;
                        }
                    }
                }

                if ($key == 'source_of_fund_answers') {
                    $oldValue = array_diff_assoc($values, $new_source_of_fund[$key]);
                    $newValue = array_diff_assoc($new_source_of_fund[$key], $values);

                    foreach ($oldValue as $oKey => $value) {
                        if ($value === '') {
                            $oldValue[$oKey] = null;
                        }
                    }

                    foreach ($newValue as $nKey => $value) {
                        if ($value === '') {
                            $newValue[$nKey] = null;
                        }
                    }

                    if (!blank($oldValue)) {
                        $old_diff[$key] = $oldValue;
                    }

                    if (!blank($newValue)) {
                        $new_diff[$key] = $newValue;
                    }
                }
            }

            if (!blank($old_diff) || !blank($new_diff)) {
                $temp_data->old = json_encode($old_diff);
                $temp_data->new = json_encode($new_diff);
                $temp_data->save();
            }
        }

        if (!blank($new)) {
            unset($new['source_of_fund_answers'], $old['source_of_fund_answers'], $new['source_of_fund_multi_answers'], $old['source_of_fund_multi_answers']);

            $table_name = 'profile_information';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $this->user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $this->user->id;
            $temp_data->application_id = $this->user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = ip_address() ?? null;
            $temp_data->order_id = $order->id;

            $oldValues = array_diff_assoc($old, $new);
            $newValues = array_diff_assoc($new, $old);

            $oldKeys = array_keys($newValues);

            $newKeys = [
                'professionalism' => 'professionalism_id',
                'province' => 'province_id',
                'passport_number' => 'passport_id',
                'business_sector' => 'business_sector_id',
                'business_facility_name' => 'institution_name',
                'business_country' => 'business_country_id',
                'show_beneficiary_name' => 'trading_on_behalf',
                'show_political_position_name' => 'politically_person',
                'id_card_number' => 'document_number',
            ];

            foreach ($oldKeys as $key) {
                if (array_key_exists($key, $newKeys)) {
                    $oldValues[$newKeys[$key]] = $oldValues[$key];
                    $newValues[$newKeys[$key]] = $newValues[$key];
                    unset($oldValues[$key], $newValues[$key]);
                }
            }

            if (!blank($oldValues) || !blank($newValues)) {
                $temp_data->old = json_encode($oldValues);
                $temp_data->new = json_encode($newValues);
                $temp_data->save();
            }
        }

        if (!blank($new_documents)) {
            $table_name = 'user_documents';
            $temp_data = TemporaryData::firstOrNew(['user_id' => $this->user->id, 'table_name' => $table_name]);
            $temp_data->user_id = $this->user->id;
            $temp_data->application_id = $this->user->application_id;
            $temp_data->table_name = $table_name;
            $temp_data->ip_address = ip_address() ?? null;
            $temp_data->order_id = $order->id;
            foreach ($old_documents as $key => $value) {
                $old_diff[$key] = array_diff_assoc($value, $new_documents[$key]);
                $new_diff[$key] = array_diff_assoc($new_documents[$key], $value);
            }
            $temp_data->old = json_encode($old_diff);
            $temp_data->new = json_encode($new_diff);
            $temp_data->save();
        }

        try {
            if ($compliance_role) {
                Mail::to($compliance_role->department_email)->locale('en')->send(new UserInformationUpdatedCompliance($this->user, 'en'));
            }
        } catch (Throwable $e) {
        }
    }

    public function updatedCitizinship($id)
    {
        $nationality_code = Country::query()->where('id', $id)->pluck('country_code')->first();
        if ($nationality_code) {
            $is_admin = auth()->user()?->isAdmin();
            $nationality_allowed = !in_array($nationality_code, $this->ignored_proof_residence_ctes);
            $not_allowed_nationality_and_admin = !$nationality_allowed && $is_admin;

            if ($nationality_allowed || $not_allowed_nationality_and_admin) {
                $this->show_residence = true;
            } elseif (!$nationality_allowed && !$is_admin) {
                $this->show_residence = false;
            }
        }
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

    private function stepRules()
    {
        $userPhone = $this->post_code . '-' . $this->phone;
        $userPhone = convert_to_e164_with_hyphen($this->phone, $this->post_code);

        // rules based steps
        $rules = [
            'personal_information' => [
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
                        !$this->id_wise_enabled &&
                            $this->multiSteps
                            && ($this->citizenship_id == $this->joCountryId && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents)))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents))
                    ),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                            $this->multiSteps
                            && (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents))
                            && ($this->citizenship_id == $this->joCountryId && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents)))
                    ),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                            $this->multiSteps
                            && ($this->citizenship_id != $this->joCountryId)
                            && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents) || (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents)))
                    ),
                'optional_passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'id_number' => [
                    'nullable',
                    'unique:user_extras,id_number,' . $this->user_extra_id . ',id,deleted_at,NULL',
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                            $this->citizenship_id == $this->joCountryId &&
                            array_key_exists('id_card_1', $this->user_identity_documents)
                            && array_key_exists('id_card_2', $this->user_identity_documents)
                            || ($this->citizenship_id == $this->joCountryId && $this->front_id && $this->back_id)
                    ),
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
                    . Rule::requiredIf(array_key_exists('passport', $this->user_identity_documents) || $this->passport),
                'residence' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        $this->multiSteps
                            && (!$this->residence && !array_key_exists('utility_bill', $this->user_identity_documents) && $this->user->userCitizenship?->country_code != 'TH')
                            && (($this->user->citizenship_id && $this->user?->citizenship_id != $this->joCountryId) || $this->user?->country_id != $this->joCountryId)
                    ),
            ],
            'term_and_condations' => [
                'citizenship_confirmed_at' => 'nullable|' . Rule::requiredIf($this->multiSteps),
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

            foreach ($this->professionalism_titels as $fields) {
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
                            foreach ($answers as $answer_id => $answer) {
                                if ($answer === false) {
                                    unset($this->source_of_fund_multi_answers[$question_id][$answer_id]);
                                }
                            }
                        }
                    }

                    $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] .= 'exists:source_of_fund_answers,id,deleted_at,NULL';
                } else {
                    $variable_name = 'source_of_fund_answers.' . ($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-') . $question['id'];
                    $roule_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $roule_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $roule_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric|min:1';
                    }
                    $rules['source_of_income'][$variable_name] = $roule_text;
                }
            }
        }

        if ($this->form == 'term_and_condations' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['term_and_condations']['politically_exposed_confirm'] = 'required|in:1';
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

    public function updated($name, $value)
    {
        $updateDirectlyFields = [
            'password',
        ];

        if (!in_array($name, $updateDirectlyFields)) {
            $this->shouldCreatePendingOrder = true;
        }

        $this->is_dirty = true;
    }
}
