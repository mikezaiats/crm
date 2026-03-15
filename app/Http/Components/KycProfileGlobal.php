<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\Application;
use App\Models\CountryEntityRiskLevel;
use App\Models\Gender;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\KYCSubmission;
use App\Models\Role;
use App\Models\SourceOfFundQuestion;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserExtra;
use App\Rules\AcceptedRegulationCountry;
use App\Rules\EnglishAlphaNumberDash;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Rules\WithoutNumbers;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\RedirectsImpersonationUser;
use App\Traits\WithCustomFileUploads;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Throwable;

/*
Account type: Individual && Demo
Entities: Global
*/
class KycProfileGlobal extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use KYCSubmission;
    use HandlesKycStepNavigation;

    public $user;

    public $data;

    public $birthdate;

    public $app_strength;

    public $genders;

    public $user_documents;

    public $completed_profile;

    public $form;

    public $countries;

    public $nationalities;

    public $currentStep = 0;

    public $multiSteps;

    public $forms;

    public $totalStep;

    public $is_user;

    public $today_trials;

    public $password = '';

    public $first_name;

    public $last_name;

    public $email;

    public $gender_id;

    public $country_id;

    public $citizenship_id;

    public $address;

    public $city;

    public $shareholding_percentage;

    public $front_id;

    public $back_id;

    public $utility_bills;

    public $other_document;

    public $optional_utility_bills;

    public $phone_number;

    public $post_code;

    public $affiliate_website;

    public $affiliate_additional_info;

    public $id_card_number;

    public $place_of_issue;

    public $user_extra_id;

    public $source_of_answers;

    public $apiUrl;

    public $externalUserId;

    public $accessToken;

    public $certificate_of_incorporation;

    public $opened_modal = false;

    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $other_docs = [];

    public $source_of_fund_multi_answers = [];

    public $affiliate_website_id;

    public $trading_on_behalf;

    public $real_beneficiary_name;

    public $show_beneficiary_name = false;

    public $show_political_position_name;

    public $show_political_position_confirm = false;

    public $politically_exposed_confirm;

    public $politically_person;

    public $political_position;

    public $citizenship_confirmed_at;

    public $app_verification = 1;

    public $thailand;

    public $upload_type;

    public $docs_uploaded = false;

    public $docs_saved = false;

    public $id_wise_enabled = false;

    public $first_name_en;

    public $second_name_en;

    public $third_name_en;

    public $last_name_en;

    public $proof_of_residence_types = [];

    public $proof_of_residence_type;

    public $name_as_per_id;

    public $residence_address;

    public $apartment;

    public $street;

    public $town;

    public $country;

    public $signature;

    public $address_confirm;

    public $date;

    public $stepsStatus = [];

    private function stepRules($form)
    {
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'seych-personal-information' => [
                // user Profile
                'first_name' => 'required|string|alpha_spaces|max:50',
                'last_name' => 'required|string|alpha_spaces|max:50',
                'first_name_en' => [
                    'nullable',
                    'string',
                    'max:191',
                    new EnglishAlphaNumberDash(),
                    new WithoutNumbers(),
                ],
                'second_name_en' => [
                    'nullable',
                    'string',
                    'max:191',
                    new EnglishAlphaNumberDash(),
                    new WithoutNumbers(),
                ],
                'third_name_en' => [
                    'nullable',
                    'string',
                    'max:191',
                    new EnglishAlphaNumberDash(),
                    new WithoutNumbers(),
                ],
                'last_name_en' => [
                    'nullable',
                    'string',
                    'max:191',
                    new EnglishAlphaNumberDash(),
                    new WithoutNumbers(),
                ],
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'post_code' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{1,5}$/',
                ],
                'phone_number' => [
                    'required',
                    'string',
                    'between:8,11',
                    new UnsignedInteger(),
                    new UniquePhone($userPhone, $this->user->id),
                ],
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'birthdate' => [
                    'nullable',
                    'date',
                    'date_format:Y-m-d',
                    'before:-18 years',
                    Rule::requiredIf($this->multiSteps),
                ],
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
                'address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'affiliate_website' => 'nullable|url|max:191',
                'affiliate_additional_info' => 'nullable|string|max:191',
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && (!array_key_exists('id_card_1', $this->user_documents) && $this->user->can('access-corporate-account'))),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('id_card_2', $this->user_documents) && $this->user->can('access-corporate-account')),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user
                        && $this->user->userCitizenship?->country_code != 'TH'
                        && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->can('access-corporate-account')),
            ],
            'seych-source-of-income' => [
                'source_of_fund_answers.*' => 'nullable',
            ],
            'upload-options' => [
                'upload_type' => $this->id_wise_enabled && $this->multiSteps && !array_key_exists('id_card_1', $this->user_documents) && !array_key_exists('id_card_2', $this->user_documents) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'seych-documents' => [
                // front and back if id wise is disabled
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled
                        && $this->is_user
                        && !$this->user->can('access-corporate-account')
                        && !array_key_exists('id_card_1', $this->user_documents)
                    ),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                        $this->is_user
                        && !$this->user->can('access-corporate-account')
                        && !array_key_exists('id_card_2', $this->user_documents)
                    ),
                // individual documents
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        $this->is_user && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->userCitizenship?->country_code != 'TH'
                    ),
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'optional_utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'proof_of_residence_type' => 'nullable' ,
                'name_as_per_id' => 'nullable|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'residence_address' => 'nullable|string|max:255|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'apartment' => 'nullable|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'street' => 'nullable|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'town' => 'nullable|string|max:255|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'country' => 'nullable|string|max:255|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'signature' => 'nullable|string|max:255|' .
                    Rule::requiredIf(
                        $this->multiSteps
                        && $this->proof_of_residence_type == 'declaration_of_address'
                    ),
                'address_confirm' => 'nullable',
            ],
            'seych-terms-and-conditions' => [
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
        ];

        if ($this->multiSteps) {
            if (count($this->proof_of_residence_types) > 1) {
                $rules['seych-documents']['proof_of_residence_type'] = 'required|in:' . implode(',', (array) $this->proof_of_residence_types);
            }

            if ($this->proof_of_residence_type == 'declaration_of_address') {
                $rules['seych-documents']['address_confirm'] = 'required|accepted';
            }
        }

        if ($form == 'seych-source-of-income' || !$this->multiSteps) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['seych-source-of-income']['source_of_fund_multi_answers.' . $question['id']] = null;
                    if ($question['is_required']) {
                        $rules['seych-source-of-income']['source_of_fund_multi_answers.' . $question['id']] .= 'required|';
                    }

                    # remove false values from request
                    if ($this->source_of_fund_multi_answers) {
                        foreach ($this->source_of_fund_multi_answers as $question_id => $answers) {
                            $this->source_of_fund_multi_answers[$question_id] = array_values(array_filter($answers, function ($answer) {
                                return $answer !== false && $answer !== '' && $answer !== null;
                            }));
                        }
                    }

                    $rules['seych-source-of-income']['source_of_fund_multi_answers.' . $question['id']] .= 'exists:source_of_fund_answers,id,deleted_at,NULL';
                } else {
                    $variable_name = 'source_of_fund_answers.' . ($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-') . $question['id'];
                    $rules_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rules_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rules_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric|min:1';
                    }
                    $rules['seych-source-of-income'][$variable_name] = $rules_text;
                }
            }
        }

        if ($form == 'seych-terms-and-conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['seych-terms-and-conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];
            foreach ($rules as $form => $value) {
                if (in_array(str_replace('-', '_', $form), $this->forms) || $form == 'seych-personal-information') {
                    foreach ($value as $k => $r) {
                        $oneStepRules[$k] = $r;
                    }
                }
            }

            return $oneStepRules;
        }

        return $rules[$form];
    }

    public function validation($form)
    {
        $this->validate($this->stepRules($form));
    }

    public function getData($step)
    {
        $this->form = str_replace('_', '-', $this->forms[$step]);

        $user = $this->user;

        $user->loadMissing([
            'userExtra', 'application'
        ]);

        $userExtra = $user->userExtra;

        $this->affiliate_website_id = $this->user->application->affiliate_website_id;

        if ($this->form == 'seych-personal-information' || ($this->multiSteps == false && in_array('seych-personal-information', $this->forms))) {
            $this->first_name = $user->isAnonymous() ? null : $user->first_name;
            $this->last_name = $user->last_name;
            $this->email = $user->email;
            $this->gender_id = $user->gender_id;
            $this->birthdate = $user->birthdate;
            $this->country_id = $user->country_id;
            $this->citizenship_id = $user->citizenship_id;
            $this->address = $user->address;
            $this->city = $user->city;
            $this->first_name_en = $user->userExtra?->first_name_en;
            $this->second_name_en = $user->userExtra?->second_name_en;
            $this->third_name_en = $user->userExtra?->third_name_en;
            $this->last_name_en = $user->userExtra?->last_name_en;

            if ($user->phone) {
                $phone = explode('-', (string) $user->phone);
                $this->post_code = $phone[0] ?? '';
                $this->phone_number = $phone[1] ?? '';
            }

            try {
                $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;
            } catch (Throwable $e) {
                // if the profile strength get error, re-prepare it
                $profile_strength = Application::prepareProfileStrength($this->user->application->appType->name, $this->user);

                $this->user->application->profile_strength = json_encode($profile_strength);
                $this->user->application->save();

                $this->completed_profile = $profile_strength['profile_information'][$this->user->id] == 1 ?? false;
            }

            if ($this->user->can('access-affiliate-account')) {
                $this->affiliate_website = $user->userExtra->website ?? null;
                $this->affiliate_additional_info = $user->userExtra->additional_info ?? null;
            }

            $this->form = 'seych-personal-information';
        }

        if ($this->form == 'seych-source-of-income' || !$this->multiSteps) {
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

            // to fill the gap for not answered questions
            if ($source_of_fund->count() != $user_answers->count() && !$this->multiSteps) {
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

        if ($this->form == 'seych-documents' || ($this->multiSteps == false && in_array('seych-documents', $this->forms))) {
            // in case proof_of_residence_types = declaration_of_address
            $this->name_as_per_id = $userExtra?->name_as_per_id;
            $this->residence_address = $userExtra?->residence_address;
            $this->apartment = $userExtra?->apartment;
            $this->street = $userExtra?->street;
            $this->town = $userExtra?->town;
            $this->country = $userExtra?->country;
            $this->signature = $userExtra?->signature;
            $this->address_confirm = isset($userExtra?->address_confirm) && $userExtra->address_confirm == '1' ? true : false;
            $this->date = $userExtra?->date;

            // default proof_of_residence_type
            $this->proof_of_residence_type = 'proof_of_residence';
            if (!empty($this->name_as_per_id)) {
                // it means, user has filled declaration_of_address before and declaration_of_address selected
                $this->proof_of_residence_type = 'declaration_of_address';
            }

            // declaration_of_address if only not in high risk country
            $this->proof_of_residence_types = UserDocument::$proof_of_residence_types;

            if ($this->user->country_id && $this->user->application->affiliate_website_id) {
                $risk_rating = CountryEntityRiskLevel::query()
                    ->where('country_id', $this->user->country_id)
                    ->where('affiliate_website_id', $this->user->application->affiliate_website_id)
                    ->value('risk_level');

                if ($risk_rating && in_array(CountryEntityRiskLevel::RISK_RATING[$risk_rating], ['medium_risk', 'high_risk', 'enhanced_high_risk'])) {
                    $key = array_search('declaration_of_address', $this->proof_of_residence_types);
                    if ($key !== false) {
                        unset($this->proof_of_residence_types[$key]);

                        // set default proof of residence type if the current one is declaration_of_address
                        $this->proof_of_residence_type = 'proof_of_residence';
                    }
                }
            }
        }

        if ($this->form == 'upload-options' && $this->multiSteps) {
            $this->upload_type = null;
        }

        $userExtra = $this->user->userExtra;
        $this->user_extra_id = $userExtra ? $userExtra->id : null;

        if ($userExtra) {
            if ($this->form == 'seych-terms-and-conditions' || ($this->multiSteps == false && in_array('seych-terms-and-conditions', $this->forms))) {
                $this->trading_on_behalf = $userExtra->trading_on_behalf;
                $this->show_beneficiary_name = $userExtra->trading_on_behalf ? true : false;
                $this->real_beneficiary_name = $userExtra->real_beneficiary_name;
                $this->show_political_position_name = $userExtra->politically_person == '1' ? true : false;
                $this->show_political_position_confirm = isset($userExtra->politically_person) && $userExtra->politically_person == '0' ? true : false;
                $this->politically_person = $userExtra->politically_person;
                $this->political_position = $userExtra->political_position;
                $this->id_card_number = $userExtra->document_number;
                $this->place_of_issue = $userExtra->place_of_issue;
                $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at ? true : false;

                if ($userExtra->politically_person == '0') {
                    $this->politically_exposed_confirm = true;
                } else {
                    $this->politically_exposed_confirm = false;
                }

                $userExtra->save();
                $this->user_extra_id = $userExtra->id;
            }
        }
    }

    public function store()
    {
        $this->validation($this->form);

        $user = $this->user;
        $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);

        if ($this->form == 'seych-personal-information' || !$this->multiSteps) {
            // store personal information
            $user = $this->user;
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->email = $this->email;
            $user->gender_id = $this->gender_id;
            $user->birthdate = $this->birthdate;
            $user->phone = implode('-', [$this->post_code, $this->phone_number]);
            $user->country_id = $this->country_id;
            $user->citizenship_id = $this->citizenship_id;
            $user->address = $this->address;
            $user->city = $this->city;

            $userExtra->first_name_en = $this->first_name_en;
            $userExtra->second_name_en = $this->second_name_en;
            $userExtra->third_name_en = $this->third_name_en;
            $userExtra->last_name_en = $this->last_name_en;
            $userExtra->save();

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
        }

        if ($this->form == 'seych-source-of-income' || !$this->multiSteps) {
            if ($this->source_of_fund_answers) {
                foreach ($this->source_of_fund_answers as $key => $value) {
                    $answer = explode('-', $key);
                    $to_insert = [
                        'source_of_fund_question_id' => $answer[1],
                        $answer[0] => $value ?: null,
                    ];
                    $user->userSourceOfFundAnswers()->updateOrCreate([
                        'source_of_fund_question_id' => $answer[1],
                    ], $to_insert);
                }
            }

            // for multi-answers
            if ($this->source_of_fund_multi_answers) {
                foreach ($this->source_of_fund_multi_answers as $question_id => $answers) {
                    $user->userSourceOfFundAnswers()->where('source_of_fund_question_id', $question_id)->whereNotIn('source_of_fund_answer_id', $answers)->delete();
                    foreach ($answers as $answer) {
                        $to_insert = [
                            'source_of_fund_question_id' => $question_id,
                            'source_of_fund_answer_id' => $answer,
                        ];
                        $user->userSourceOfFundAnswers()->firstOrCreate($to_insert);
                    }
                }
            }

            if ($user->userSourceOfFundAnswers()->exists()) {
                if ((count($this->source_of_fund_questions) <= $user->userSourceOfFundAnswers()->count())) {
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('source_of_income', $this->user);
                } else {
                    Application::updateApplicationStrength('source_of_income', $this->user, '0');
                }
            }
        }

        if ($this->form == 'seych-documents' || !$this->multiSteps) {
            if ($this->certificate_of_incorporation) {
                $path = $this->storeFile($this->certificate_of_incorporation, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $this->user->id,
                    'type' => 'certificate_of_incorporation',
                ], [
                    'path' => $path,
                ]);

                $this->user_documents['certificate_of_incorporation'] = $path;
            }

            if ($this->front_id) {
                $path = $this->storeFile($this->front_id, 'storage/user-documents');

                UserDocument::query()->updateOrCreate([
                    'user_id' => $this->user->id,
                    'type' => 'id_card_1',
                ], [
                    'path' => $path,
                ]);

                $this->user_documents['id_card_1'] = $path;
            }

            if ($this->back_id) {
                $path = $this->storeFile($this->back_id, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $this->user->id,
                    'type' => 'id_card_2',
                ], [
                    'path' => $path,
                ]);

                $this->user_documents['id_card_2'] = $path;
            }

            if ($this->utility_bills) {
                $path = $this->storeFile($this->utility_bills, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'utility_bill',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['utility_bill'] = $path;
            }

            if ($this->optional_utility_bills) {
                $path = $this->storeFile($this->optional_utility_bills, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'others',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['optional_utility_bills'] = $path;
            }

            if ($this->other_document) {
                $path = $this->storeFile($this->other_document, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'others',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['other_document'] = $path;
            }

            if ($this->proof_of_residence_type && $this->proof_of_residence_type == 'declaration_of_address') {
                // store declaration of address fields
                $userExtra->name_as_per_id = $this->name_as_per_id;
                $userExtra->residence_address = $this->residence_address;
                $userExtra->apartment = $this->apartment;
                $userExtra->street = $this->street;
                $userExtra->town = $this->town;
                $userExtra->country = $this->country;
                $userExtra->signature = $this->signature;
                $userExtra->date = now();
                $userExtra->address_confirm = isset($this->address_confirm) && $this->address_confirm ? '1' : null;

                // delete the optional_utility_bills and other_document if exist
                UserDocument::query()->where('user_id', $this->user->id)->where('type', 'others')->delete();
            } else {
                $userExtra->name_as_per_id = null;
                $userExtra->residence_address = null;
                $userExtra->apartment = null;
                $userExtra->street = null;
                $userExtra->town = null;
                $userExtra->country = null;
                $userExtra->signature = null;
                $userExtra->date = null;
                $userExtra->address_confirm = null;
            }

            $userExtra->save();

            $required_documents = [
                'id_card_1',
                'utility_bill',
            ];

            if (!$this->id_wise_enabled) {
                $required_documents[] = 'id_card_2';
            }

            // return true if all required documents is uploaded
            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $this->user->id, $user);
            }
        }

        if ($this->form == 'seych-terms-and-conditions' || (!$this->multiSteps)) {
            // update user jscs extra attributes
            $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
            $userExtra->trading_on_behalf = $this->trading_on_behalf;
            $userExtra->real_beneficiary_name = $this->real_beneficiary_name;
            $userExtra->politically_person = $this->politically_person;
            $userExtra->political_position = $this->political_position;
            $userExtra->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
            if ($userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
            $userExtra->save();

            if (isset($userExtra->trading_on_behalf, $userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            } else {
                Application::updateApplicationStrength('terms_and_conditions', $this->user, '0');
            }
        }

        $required_documents = [
            'id_card_1',
            'id_card_2',
            'utility_bill',
        ];

        // return true if all required documents is uploaded
        if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
            $this->markStepCompleted();
            Application::updateApplicationStrength('documents->' . $this->user->id, $user);
        }

        UserProfileInformationUpdated::dispatch($this->user->application);

    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->user = $user;

        $this->id_wise_enabled = (bool) affiliate_config_key('idwise_enabled', $user->application->affiliateWebsite?->iso);

        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        if (!in_array(auth()->user()?->role?->name, Role::$client_roles)
            && (auth()->user()?->cannot('edit-manage_application')
                || (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && !$user->application->canBeEditable()))
        ) {
            $this->app_verification = 0;
        }

        $this->multiSteps = $multiSteps;
        $this->is_user = auth()->user()?->can('access-user-account');
        $this->app_strength = Application::getApplicationStrength($this->user);

        $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId(
            all: !$this->multiSteps
        );

        $this->nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
            all: !$this->multiSteps
        );

        $this->genders = Gender::getGenders()->toArray();

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_documents) > 0) {
            $this->docs_saved = true;
        }

        $this->forms = [
            'seych-personal-information',
            'seych-source-of-income',
            'seych-documents',
            'seych-terms-and-conditions',
        ];

        if ($this->id_wise_enabled && $multiSteps) {
            array_splice($this->forms, 2, 0, 'upload-options');
        }

        $source_of_fund = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->user->application->affiliate_website_id)->pluck('id')->toArray();
        $del_val = 'seych-source-of-income';
        if (!$source_of_fund) {
            if ($key = array_search($del_val, $this->forms)) {
                array_splice($this->forms, $key, 1);
            }
        }

        if (has_mobile_token()) {
            $this->forms = array_values(
                collect($this->forms)
                    ->reject(fn ($form) => in_array($form, [
                        'upload-options',
                        'seych-documents'
                    ]))
                    ->toArray()
            );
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
            'seych-personal-information' => 'profile_information',
            'seych-source-of-income' => 'source_of_income',
            'upload-options' => 'documents',
            'seych-documents' => 'documents',
            'seych-terms-and-conditions' => 'terms_and_conditions',
        ];

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength,
            $formToStrengthKey
        );

        $this->getData($this->currentStep);
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-profile-global');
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
                 $this->user->userExtra?->$form_mapping_field)) {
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

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
    }
}
