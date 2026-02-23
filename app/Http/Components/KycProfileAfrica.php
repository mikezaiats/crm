<?php

namespace App\Http\Components;

use App\Helpers\DocumentHelper;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\KYCSubmission;
use Throwable;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Models\UserExtra;
use App\Models\UserTitle;
use App\Rules\UniquePhone;
use App\Models\Application;
use Illuminate\Support\Arr;
use App\Models\UserDocument;
use App\Rules\StrongPassword;
use App\Rules\WithoutNumbers;
use App\Models\BusinessSector;
use App\Rules\UnsignedInteger;
use App\Models\Professionalism;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Mail\RiskWarningDisclosureNotify;
use App\Models\AccountForm;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Rules\EnglishAlphaNumberDash;
use App\Traits\WithCustomFileUploads;
use App\Rules\AcceptedRegulationCountry;
use App\Models\PoliticallyPersonQuestion;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\RedirectsImpersonationUser;
use Carbon\Carbon;

/*
Account type: Individual && Demo
Entities: Africa
*/
class KycProfileAfrica extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use KYCSubmission;
    use HandlesKycStepNavigation;

    public $currentStep = 0;

    public $totalStep;

    public $birthdate;

    public $numberOfSteps = 5;

    public $form;

    public $proof_of_residence_type;

    public $show_kra = false;

    public $show_affidavit = false;

    public $kra_completed = false;

    public $affidavit_completed = false;

    public $forms;

    public $user;

    public $password = '';

    public $userTitles;

    public $countries;

    public $nationalities;

    public $genders;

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

    public $kra;

    public $name_as_per_id;

    public $residence_address;

    public $town;

    public $country;

    public $signature;

    public $date;

    public $address_confirm;

    public $professionalism_fields = [];

    public $first_name;

    public $city;

    public $last_name;

    public $first_name_en;

    public $second_name_en;

    public $third_name_en;

    public $last_name_en;

    public $email;

    public $gender_id;

    public $post_code;

    public $phone_number;

    public $user_title_id;

    public $citizenship_id;

    public $place_of_residence;

    public $expiry_date;

    public $user_eligibility_answers = [];

    public $place_of_birth;

    public $address;

    public $country_id;

    public $id_number;

    public $job_title;

    public $passport_number;

    public $id_card_number;

    public $docs_uploaded = false;

    public $docs_saved = false;

    public $place_of_issue;

    public $professionalism;

    public $multiSteps;

    public $business_sector;

    public $business_facility_name;

    public $business_nature;

    public $business_address;

    public $employment_source_of_fund;

    public $educational_major;

    public $show_political_position_name;

    public $show_political_position_confirm = false;

    public $politically_exposed_confirm;

    public $politically_person;

    public $us_citizen;

    public $political_position;

    public $citizenship_confirmed_at;

    public $front_id;

    public $back_id;

    public $passport;

    public $other_docs;

    public $optional_passport;

    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $source_of_fund_multi_answers = [];

    public $app_verification = 1;

    public $political_questions;

    public $app_strength;

    public $is_user;

    public $show_next_question = false;

    public $show_open_account_message = false;

    public $stop_application_message = false;

    public $show_us_citizen_confirm = false;

    public $us_citizen_confirm;

    public $upload_type;

    public $id_wise_enabled = false;

    public $age_risk_acknowledged_at;

    public $age_risk_acknowledged_confirmed_at;

    public $client_is_in_advanced_age = false;

    public $send_extra_signed_doc = false;

    public $risk_warning_disclosure_document;

    public $stepsStatus = [];

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
    }

    public function mount(User $user, $multiSteps = true)
    {
        $this->id_wise_enabled = (bool) affiliate_config_key('idwise_enabled', 'africa');

        $this->multiSteps = $multiSteps;
        $this->user = $user;
        $this->affiliate_website_id = $user->application->affiliate_website_id;
        $this->app_strength = Application::getApplicationStrength($this->user);
        $this->is_user = auth()->user()?->can('access-user-account');

        $this->risk_warning_disclosure_document = AccountForm::query()
            ->translated()
            ->whereIn('key', ['risk-warning-disclosure-2'])
            ->where(function ($query) {
                $query->whereJsonContains('websites', ['all'])->orWhereJsonContains('websites', (string) $this->affiliate_website_id);
            })
            ->where(function ($query) {
                return $query->whereJsonContains('countries', ['all'])->orWhereJsonContains('countries', (string) $this->user->country_id);
            })
            ->get()
            ->pluck('file', 'name')
            ->first();

        if ($user->birthdate) {
            $age = Carbon::parse($user->birthdate)->age;
            if ($age >= 50) {
                $this->client_is_in_advanced_age = true;
            }

            $this->age_risk_acknowledged_confirmed_at = $user->userExtra?->age_risk_acknowledged_at ?? null;
            $this->age_risk_acknowledged_at = $user->userExtra?->age_risk_acknowledged_at ? true : false;
        }

        $this->forms = [
            'africa-personal-information',
            'africa-employment-information',
            'africa-source-of-income',
            'africa-client-eligibility',
            'africa-documents',
            'africa-terms-and-conditions',
        ];

        if ($this->id_wise_enabled && $multiSteps) {
            $this->forms = array_merge(array_slice($this->forms, 0, 4), ['upload-options'], array_slice($this->forms, 4));
        }

        if (has_mobile_token()) {
            $this->forms = array_values(
                collect($this->forms)
                    ->reject(fn ($form) => in_array($form, [
                        'upload-options',
                    ]))
                    ->toArray()
            );
        }

        $this->form = $this->forms[$this->currentStep];
        $this->numberOfSteps = count($this->forms);

        // step 1  users table
        $this->initUserValues($user);
    }

    public function fetch($step)
    {
        // fetch data based on step
        $this->form = str_replace('_', '-', $this->forms[$step]);

        if ($this->form == 'africa-personal-information' || !$this->multiSteps) {
            $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId(
                all: !$this->multiSteps
            );

            $this->nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
                all: !$this->multiSteps
            );

            $this->genders = Gender::getGenders()->toArray();
            $this->userTitles = UserTitle::getTitles()->toArray();
        }

        if ($this->form == 'africa-employment-information' || !$this->multiSteps) {
            $this->professionalisms = collect(Professionalism::getProfessionalisms()->where('key', '!=', 'retired'))
                ->mapWithKeys(function ($value, $key) {
                    if ($value->key == 'business_owner') {
                        $value->key = 'self_employed';
                        $value->name = trans('content.self_employed');
                    }

                    return [$key => $value];
                })->toArray();

            $this->professionalism_titles = Professionalism::$titles[$this->affiliate_website_id];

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

        if ($this->form == 'africa-source-of-income' || !$this->multiSteps) {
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

            $order = ['checkbox', 'radio', 'number', 'text', 'dropdown', 'file'];

            usort($this->source_of_fund_questions, function ($a, $b) use ($order) {
                return array_search($a['type'], $order) - array_search($b['type'], $order);
            });

            $user_answers = $this->user->userSourceOfFundAnswers()
                ->with(['sourceOfFundQuestion'])
                ->get()
                ->groupBy('source_of_fund_question_id');

            if ($user_answers?->isNotEmpty()) {
                foreach ($user_answers as $question_id => $answers) {
                    if (count($answers) == 1 && $answers[0]->sourceOfFundQuestion?->type != 'checkbox') {
                        $key = ($answers[0]['answer_text'] ? 'answer_text' : 'source_of_fund_answer_id');
                        $this->source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];
                    } else {
                        if (!isset($this->source_of_fund_multi_answers[$question_id])) {
                            $this->source_of_fund_multi_answers[$question_id] = [];
                        }

                        foreach ($answers as $answer) {
                            $this->source_of_fund_multi_answers[$question_id][] = (string) $answer['source_of_fund_answer_id'];
                        }
                    }
                }
            }
        }

        if ($this->form == 'africa-client-eligibility' || !$this->multiSteps) {
            $this->user_eligibility_answers = $this->user->userPoliticallyPersonAnswers()->whereNotNull('answer_text')->pluck('answer_text', 'kyc_questionnaire_id');

            $this->political_questions = PoliticallyPersonQuestion::getTranslatedContent(
                PoliticallyPersonQuestion::query()
                    ->where('affiliate_website_id', $this->affiliate_website_id)->get(),
                session('locale')
            );

            if (isset($this->user_eligibility_answers[$this->political_questions->last()?->id])) {
                $this->show_next_question = true;
            }

            if (isset($this->user_eligibility_answers[$this->political_questions->first()?->id])) {
                if ($this->user_eligibility_answers[$this->political_questions->first()?->id] == '0') {
                    $this->show_next_question = true;
                }
            }
        }

        if ($this->form == 'africa-documents') {
            $this->user_identity_documents = $this->user->userDocument->pluck('path', 'type')->toArray();

            $userExtra = UserExtra::query()->where('user_id', $this->user->id)->first();

            if ($userExtra) {
                $this->residence_address = $userExtra->residence_address;
                $this->town = $userExtra->town;
                $this->country = $userExtra->country;
                $this->signature = $userExtra->signature;
                $this->date = $userExtra->date;
                $this->address_confirm = isset($userExtra->address_confirm) && $userExtra->address_confirm == '1' ? true : false;
                $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at;
            }
        }
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-profile-africa');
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
        $user->city = $this->city;
        $user->phone = implode('-', [$this->post_code, $this->phone_number]);
        $user->birthdate = $this->birthdate;
        $user->country_id = $this->place_of_residence;

        if (trim($this->password) != '') {
            $user->password = bcrypt($this->password);
            $user->passwords()->create(['password' => $user->password]);

            try {
                // notify CS department
                $cs_role = Role::roleAffiliateBased('jr-customer-service');
                if ($cs_role->department_email) {
                    Mail::to($cs_role->department_email)->locale('en')->send(new ChangePasswordNotifyCS($user));
                }
            } catch (Throwable $e) {
                report_error(['table_name' => 'change_password_notify_cs'], $e);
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

        if (!$this->multiSteps) {
            if ($this->checkRequiredFields($this->form)) {
                // update strength after check required fields
                $this->markStepCompleted();
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
            } else {
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user, '0.5');
            }
        } else {
            $this->markStepCompleted();
            Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
        }

        // update user jscs extra attributes
        $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
        $userExtra->user_title_id = $this->user_title_id;
        $userExtra->first_name_en = $this->first_name_en;
        $userExtra->second_name_en = $this->second_name_en;
        $userExtra->third_name_en = $this->third_name_en;
        $userExtra->last_name_en = $this->last_name_en;
        $userExtra->place_of_birth = $this->place_of_birth;
        $userExtra->professionalism_id = $this->professionalism;
        $userExtra->business_sector_id = !empty($this->business_sector) ? $this->business_sector : null;
        $userExtra->institution_name = $this->business_facility_name;
        $userExtra->business_nature = $this->business_nature;
        $userExtra->business_address = $this->business_address;
        $userExtra->educational_major = !empty($this->educational_major) ? $this->educational_major : null;
        $userExtra->business_country_id = !empty($this->business_country) ? $this->business_country : null;
        $userExtra->business_province_id = !empty($this->business_province_id) ? $this->business_province_id : null;
        $userExtra->business_city = !empty($this->business_city) ? $this->business_city : null;
        $userExtra->employment_source_of_fund = $this->employment_source_of_fund;
        $userExtra->age_risk_acknowledged_at = $this->client_is_in_advanced_age ? now() : null;

        $professionalisms_data = true;

        if ($this->multiSteps) {
            $value = $this->professionalism;
            $professionalism = Arr::first($this->professionalisms ?? [], function ($x) use ($value) {
                return $x['id'] == $value;
            });

            $key = $professionalism['key'] ?? null;
            $this->professionalism_fields = $this->professionalism_titles[$key] ?? [];
            $answers = 0;

            foreach ($this->professionalism_fields as $key => $professionalism_field) {
                if ($this->$key) {
                    $answers++;
                }
            }

            if (count($this->professionalism_fields) != $answers) {
                $professionalisms_data = false;
            }
        }

        if ($userExtra->professionalism_id) {
            $this->markStepCompleted();
            Application::updateApplicationStrength('employment_information', $this->user);
        }
        $userExtra->save();

        if ($this->form == 'africa-client-eligibility' || !$this->multiSteps) {
            foreach ($this->user_eligibility_answers as $question_id => $answer) {
                $to_insert = [
                    'kyc_questionnaire_id' => $question_id,
                    'answer_text' => (int) $answer ?? null,
                ];

                $user->userPoliticallyPersonAnswers()->updateOrCreate([
                    'kyc_questionnaire_id' => $question_id,
                ], $to_insert);
            }

            if ($user->userPoliticallyPersonAnswers->count() > 0) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('politically_person', $this->user);
            } else {
                Application::updateApplicationStrength('politically_person', $this->user, '0');
            }
        }

        if ($this->form == 'africa-terms-and-conditions' || !$this->multiSteps) {
            $userExtra->politically_person = $this->politically_person;
            $userExtra->political_position = $this->political_position;
            $userExtra->place_of_issue = $this->place_of_issue;
            $userExtra->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
            $userExtra->save();
        }

        $this->user_extra_id = $userExtra->id;

        if ($this->form == 'africa-source-of-income' || !$this->multiSteps) {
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
                    $user->userSourceOfFundAnswers()->where('source_of_fund_question_id', $question_id)->whereNotIn('source_of_fund_answer_id', $answers)->delete();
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

        $professionalisms_data = true;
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

            if (count($this->professionalism_fields) != $answers) {
                $professionalisms_data = false;
            }
        }

        if ($userExtra->professionalism_id) {
            $this->markStepCompleted();
            Application::updateApplicationStrength('employment_information', $this->user);
        }

        if ($this->form == 'africa-documents' || !$this->multiSteps) {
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

            if ($this->kra) {
                $path = $this->storeFile($this->kra, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'kra',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['kra'] = $path;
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

            $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
            $userExtra->residence_address = $this->residence_address;
            $userExtra->town = $this->town;
            $userExtra->country = $this->country;
            $userExtra->signature = $this->signature;
            $userExtra->date = $this->date;
            $userExtra->address_confirm = isset($this->address_confirm) && $this->address_confirm ? '1' : null;
            $userExtra->passport_id = $this->passport_number;
            $userExtra->expiry_date = empty($this->expiry_date) ? null : $this->expiry_date;
            $userExtra->id_number = $this->id_number;
            $userExtra->document_number = $this->id_card_number;
            $userExtra->save();

            // check kra or affidavit strength
            if (array_key_exists('kra', $this->user_identity_documents)) {
                $this->kra_completed = true;
            } elseif (
                ($userExtra->residence_address || $this->residence_address) &&
                ($userExtra->town || $this->town) &&
                ($userExtra->country || $this->country) &&
                ($userExtra->date || $this->date) &&
                ($userExtra->address_confirm || $this->address_confirm) &&
                ($userExtra->signature || $this->signature)) {
                $this->affidavit_completed = true;
                $this->user->userDocument->where('type', 'kra')->first()?->delete();
            }

            if (array_key_exists('id_card_1', $this->user_identity_documents)
                && array_key_exists('id_card_2', $this->user_identity_documents)
                && ($this->kra_completed || $this->affidavit_completed)
                || array_key_exists('passport', $this->user_identity_documents) && ($this->kra_completed || $this->affidavit_completed)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $user->id, $user);
            }
        }

        // last step actions
        if ($this->form == 'africa-terms-and-conditions' || !$this->multiSteps) {
            $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
            $userExtra->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
            $userExtra->save();

            $this->send_extra_signed_doc = $this->client_is_in_advanced_age && $this->user->application->completed != Application::COMPLETED;

            if (isset($userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }

            // in case the age of the client is above 50, then he should be confirmed the age_risk_acknowledged_at, then an email will receive to him
            if ($this->send_extra_signed_doc && in_array(auth()->user()?->role?->name, Role::$client_roles) && !has_mobile_token()) {
                try {
                    $signedForms = DocumentHelper::getUserSignedForms(
                        user: $this->user,
                        websiteId: $this->user?->application?->affiliate_website_id,
                        locale: locale() ?? 'en',
                        formKeys: 'risk-warning-disclosure-2',
                    );

                    if ($signedForms) {
                        $registrationMailer = new RiskWarningDisclosureNotify(
                            user: $user,
                            userLocale: locale() ?? 'en',
                        );

                        $mailer = DocumentHelper::addPDFAttachments($registrationMailer, $signedForms);
                        Mail::to($this->email)->locale(locale() ?? 'en')->send($mailer);
                    }
                } catch (Throwable $e) {
                    report_error(['table_name' => 'risk_warning_disclosure_notify'], $e);
                }
            }
        }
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

    public function updatedProofOfResidenceType()
    {
        switch ($this->proof_of_residence_type) {
            case 'kra':
                $this->show_kra = true;
                $this->show_affidavit = false;
                $this->residence_address = null;
                $this->town = null;
                $this->country = null;
                $this->signature = null;
                $this->date = null;
                $this->address_confirm = false;

                break;

            case 'affidavit':
                $this->show_kra = false;
               
                unset($this->user_identity_documents['kra']);
                $this->show_affidavit = true;
                $this->kra = null;

                break;
        }
    }

    public function checkRequiredFields($form)
    {
        $this->multiSteps = true;
        $form_inputs = $this->stepRules();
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
                } elseif (str()->contains($form_input_rules, 'required')) {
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

    public function updatedUserEligibilityAnswers()
    {
        $first_q = $this->user_eligibility_answers[$this->political_questions->first()->id];
        $second_q = null;

        if (isset($this->user_eligibility_answers[$this->political_questions->last()->id])) {
            $second_q = $this->user_eligibility_answers[$this->political_questions->last()->id];
        }

        if ($first_q == 0) {
            $this->show_next_question = true;
        } else {
            $this->show_next_question = false;
        }

        if (isset($second_q) && $second_q == 0 && $this->multiSteps) {
            $this->show_open_account_message = true;
        } else {
            $this->show_open_account_message = false;
        }
    }

    public function updatedUsCitizen()
    {
        if ($this->us_citizen) {
            $this->show_us_citizen_confirm = false;
            $this->stop_application_message = true;
        } else {
            $this->show_us_citizen_confirm = true;
            $this->stop_application_message = false;
        }
    }

    public function updatedBirthdate($value)
    {
        if ($value) {
            $age = Carbon::parse($value)->age;
            if ($age >= 50) {
                $this->client_is_in_advanced_age = true;
            } else {
                $this->client_is_in_advanced_age = false;
                $this->age_risk_acknowledged_at = null;
            }
        } else {
            $this->client_is_in_advanced_age = false;
            $this->age_risk_acknowledged_at = null;
        }
    }

    public function uploadOptions($type = 'scan_qr')
    {
        $this->upload_type = $type;

        $this->next();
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
        $this->place_of_residence = $user->country_id;
        $this->address = $this->user->address;
        $this->birthdate = $this->user->birthdate;

        // step 3 users table
        $phone = explode('-', $this->user->phone);
        $this->post_code = $phone[0] ?? '';
        $this->phone_number = $phone[1] ?? '';

        $userExtra = $this->user->userExtra;
        $this->user_extra_id = $userExtra ? $userExtra->id : null;

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_identity_documents) > 0) {
            $this->docs_saved = true;
        }

        $this->user_title_id = $userExtra?->user_title_id;
        $this->first_name_en = $userExtra?->first_name_en;
        $this->second_name_en = $userExtra?->second_name_en;
        $this->third_name_en = $userExtra?->third_name_en;
        $this->last_name_en = $userExtra?->last_name_en;
        $this->residence_address = $userExtra?->residence_address;
        $this->town = $userExtra?->town;
        $this->country = $userExtra?->country;
        $this->signature = $userExtra?->signature;
        $this->date = $userExtra?->date;
        $this->address_confirm = isset($userExtra?->address_confirm) && $userExtra?->address_confirm == '1' ? true : false;
        $this->passport_number = $userExtra?->passport_id;
        $this->expiry_date = $userExtra?->expiry_date ?? null;
        $this->id_number = $userExtra?->id_number;
        $this->job_title = $userExtra?->job_title;
        $this->business_sector = $userExtra?->business_sector_id;
        $this->business_facility_name = $userExtra?->institution_name;
        $this->business_nature = $userExtra?->business_nature;
        $this->business_address = $userExtra?->business_address;
        $this->business_country = $userExtra?->business_country_id;
        $this->business_province_id = $userExtra?->business_province_id;
        $this->business_city = $userExtra?->business_city;
        $this->educational_major = $userExtra?->educational_major;
        $this->place_of_birth = $userExtra?->place_of_birth;
        $this->professionalism = $userExtra->professionalism_id ?? ($this->professionalisms[0]['id'] ?? null);
        $this->employment_source_of_fund = $userExtra?->employment_source_of_fund;
        $this->show_political_position_name = $userExtra?->politically_person == '1' ? true : false;
        $this->show_political_position_confirm = isset($userExtra?->politically_person) && $userExtra?->politically_person == '0' ? true : false;
        $this->politically_person = $userExtra?->politically_person;
        $this->political_position = $userExtra?->political_position;
        $this->id_card_number = $userExtra?->document_number;
        $this->place_of_issue = $userExtra?->place_of_issue;
        $this->citizenship_confirmed_at = isset($userExtra?->citizenship_confirmed_at) ? true : false;
        $this->show_us_citizen_confirm = isset($userExtra?->citizenship_confirmed_at) ? true : false;

        $this->us_citizen = isset($userExtra?->citizenship_confirmed_at) ? '0' : null;

        if ($userExtra?->politically_person == '0') {
            $this->politically_exposed_confirm = true;
        } else {
            $this->politically_exposed_confirm = false;
        }

        if (array_key_exists('kra', $this->user_identity_documents)) {
            $this->proof_of_residence_type = 'kra';
            $this->show_kra = true;
            $this->show_affidavit = false;
        } elseif (isset($userExtra?->residence_address) ||
            isset($userExtra?->town) ||
            isset($userExtra?->country) ||
            isset($userExtra?->signature) ||
            isset($userExtra?->date)) {
            $this->proof_of_residence_type = 'affidavit';
            $this->show_affidavit = true;
            $this->show_kra = false;
        }

        $this->totalStep = count($this->forms) - 1;

        $missing = $this->getMissingStrengthForms();

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $this->id_wise_enabled
        );

        $formToStrengthKey = [
            'africa-personal-information' => 'profile_information',
            'africa-source-of-income' => 'source_of_income',
            'africa-client-eligibility' => 'politically_person',
            'africa-employment-information' => 'employment_information',
            'africa-documents' => 'documents',
            'africa-terms-and-conditions' => 'terms_and_conditions',
            'upload-options' => 'documents',
        ];

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength,
            $formToStrengthKey
        );

        $this->fetch($this->currentStep);
    }

    private function stepRules($form = null)
    {
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'africa-personal-information' => [
                'user_title_id' => 'nullable|exists:user_titles,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'first_name' => 'required|string|max:191',
                'last_name' => 'required|string|max:191',
                'first_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'second_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'third_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'last_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'phone_number' => ['nullable', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'post_code' => 'nullable|numeric',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'place_of_residence' => [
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
                'birthdate' => [
                    'nullable',
                    'date',
                    'date_format:Y-m-d',
                    'before:-18 years',
                    Rule::requiredIf($this->multiSteps),
                ],
                'age_risk_acknowledged_at' => [
                    'nullable',
                    'boolean',
                    Rule::when($this->client_is_in_advanced_age && $this->multiSteps, ['required', 'accepted']),
                ],
                'city' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'place_of_issue' => 'nullable|string|max:191',
            ],
            'africa-source-of-income' => [
                'source_of_fund_answers.*' => 'nullable',
            ],
            'africa-client-eligibility' => [
                'user_eligibility_answers.*' => 'nullable',
            ],
            'africa-employment-information' => [
                'professionalism' => 'nullable|exists:professionalisms,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'upload-options' => [
                'upload_type' => ($this->id_wise_enabled && $this->multiSteps && !has_mobile_token()) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'africa-documents' => [
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled
                            && $this->multiSteps
                            && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents))
                    ),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled
                            && $this->multiSteps
                            && (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents))
                            && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))
                    ),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled
                            && $this->multiSteps
                            && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))
                            && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents) || (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents)))
                    ),
                'optional_passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'expiry_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:' .  now()->addMonths(6)->format('Y-m-d'),
                'id_number' => 'nullable|unique:user_extras,id_number,' . $this->user_extra_id . ',id,deleted_at,NULL|'
                    . Rule::requiredIf(!$this->id_wise_enabled),
                'passport_number' => 'nullable|unique:user_extras,passport_id,' . $this->user_extra_id . ',id,deleted_at,NULL|max:10|'
                    . Rule::requiredIf(
                        !$this->id_wise_enabled
                            && array_key_exists('passport', $this->user_identity_documents)
                            || $this->passport
                    ),
                'proof_of_residence_type' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                'kra' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'kra' && !array_key_exists('kra', $this->user_identity_documents)),
                'residence_address' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                'town' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                'country' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                'signature' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                'date' => 'nullable|date|date_format:Y-m-d|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                'address_confirm' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
            ],
            'africa-terms-and-conditions' => [
                'citizenship_confirmed_at' => 'nullable',
                'politically_person' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'political_position' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->politically_person == '1'),
                'politically_exposed_confirm' => 'nullable',
                'us_citizen' => Rule::when($this->multiSteps, 'required'),
            ],
        ];

        if ($this->proof_of_residence_type == 'affidavit' && $this->multiSteps) {
            $rules['africa-documents']['address_confirm'] = 'in:1';
        }

        if ($this->multiSteps && $this->form == 'africa-employment-information') {
            foreach ($this->professionalism_fields as $key => $field) {
                $rules['africa-employment-information'][$key] = ($field['is_required'] ? 'required' : 'nullable') . '|max:191' . ($key == 'business_province_id' && $this->business_provinces_ids ? '|in:' . implode(',', Arr::pluck($this->business_provinces_ids, 'id')) : null);
            }

            foreach ($this->professionalism_titles as $fields) {
                foreach ($fields as $key => $value) {
                    if (!array_key_exists($key, $this->professionalism_fields)) {
                        $this->$key = null;
                    }
                }
            }
        }

        if (!empty($this->source_of_fund_questions) && ($this->form == 'africa-source-of-income' || !$this->multiSteps)) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['africa-source-of-income']['source_of_fund_multi_answers.' . $question['id']] = null;
                    if ($question['is_required']) {
                        $rules['africa-source-of-income']['source_of_fund_multi_answers.' . $question['id']] .= 'required|';
                    }

                    # remove false values from request
                    if ($this->source_of_fund_multi_answers) {
                        foreach ($this->source_of_fund_multi_answers as $question_id => $answers) {
                            $this->source_of_fund_multi_answers[$question_id] = array_values(array_filter($answers, function ($answer) {
                                return $answer !== false && $answer !== '' && $answer !== null;
                            }));
                        }
                    }

                    $rules['africa-source-of-income']['source_of_fund_multi_answers.' . $question['id']] .= 'exists:source_of_fund_answers,id,deleted_at,NULL';
                } else {
                    $variable_name = 'source_of_fund_answers.' . ($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-') . $question['id'];
                    $rules_text = $question['is_required'] && $this->multiSteps ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rules_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rules_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric';
                    }
                    $rules['africa-source-of-income'][$variable_name] = $rules_text;
                }
            }
        }

        if ($this->form == 'africa-client-eligibility') {
            $first_index = $this->political_questions->first()?->id;
            $rules['africa-client-eligibility']["user_eligibility_answers.$first_index"] = 'required|numeric';

            if (isset($this->user_eligibility_answers[$this->political_questions->first()?->id]) && $this->user_eligibility_answers[$this->political_questions->first()?->id] == 0) {
                $last_index = $this->political_questions->last()?->id;
                $rules['africa-client-eligibility']["user_eligibility_answers.$last_index"] = 'required|numeric';
            }
        }

        if ($this->form == 'africa-terms-and-conditions') {
            if ($this->politically_person == '0') {
                $rules['africa-terms-and-conditions']['politically_exposed_confirm'] = 'required|in:1';
            }

            if ($this->us_citizen == '0') {
                $rules['africa-terms-and-conditions']['citizenship_confirmed_at'] = 'required';
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];
            foreach ($rules as $form => $value) {
                foreach ($value as $k => $r) {
                    $oneStepRules[$k] = $r;
                }
            }

            return $oneStepRules;
        }

        return $rules[$this->form];
    }
}
