<?php

namespace App\Http\Components;

use Exception;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use Livewire\Component;
use App\Models\UserExtra;
use App\Models\AsicAnswer;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Models\AsicQuestion;
use App\Models\UserDocument;
use App\Rules\StrongPassword;
use App\Rules\UnsignedInteger;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Traits\WithCustomFileUploads;
use App\Rules\AcceptedRegulationCountry;
use App\Models\SourceOfFundAnswer;
use App\Traits\RedirectsImpersonationUser;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\KYCSubmission;

/*
Account type: Individual
Entities: Cyprus
*/
class KycProfileCyprus extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use KYCSubmission;
    use HandlesKycStepNavigation;

    public $currentStep = 0;

    public $numberOfSteps = 4;

    public $app_verification = 1;

    public $multiSteps;

    public $form;

    public $forms;

    public $docs_uploaded = false;

    public $user;

    public $is_user;

    public $document_type = 'id_card';

    public $app_strength;

    public $affiliate_website_id;

    public $id_wise_enabled = false;

    public $user_documents;

    public $countries;

    public $genders;

    public $docs_saved = false;

    public $first_name;

    public $second_name_en;

    public $last_name;

    public $email;

    public $birthdate;

    public $citizenship_id;

    public $place_of_residence;

    public $city;

    public $zip_code;

    public $address;

    public $post_code;

    public $phone_number;

    public $user_extra_id;

    public $user_identity_documents;

    public $user_title_id;

    public $expiry_date;

    public $job_title;

    public $politically_person;

    public $gender_id;

    public $country;

    public $citizenship;

    public $errorMessage = false;

    public $info_declaration;

    public $no_ssn_tin_reason;

    public $contact_consent;

    public $passport;

    public $passport_number;

    public $expiration_date_passport;

    public $country_of_tax_residence;

    public $password = '';

    public $ssn_tin_number;

    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $source_of_fund_multi_answers = [];

    public $trading_experience_answers = [];

    public $investment_knowledge_answers = [];

    public $ability_answers = [];

    public $trading_experience_question;

    public $investment_knowledge_question;

    public $ability_question;

    public $user_eligibility = [];

    public $user_eligibility_investment_knowledge = [];

    public $user_eligibility_ability_knowledge = [];

    public $shouldBeTextAnswers = [];

    public $shouldBeTextAnswersSource = [];

    public $user_eligibility_text_answers = [];

    public $upload_type;

    public $front_id;

    public $back_id;

    public $residence;

    public $optional_passport;

    public $other_docs;

    public $id_number;

    public $id_card_number;

    public $trading_on_behalf;

    public $real_beneficiary_name;

    public $political_position;

    public $place_of_issue;

    public $citizenship_confirmed_at;

    public $show_beneficiary_name = false;

    public $show_political_position_name;

    public $show_political_position_confirm;

    public $politically_exposed_confirm;

    public $drivers_1;

    public $drivers_2;

    public $has_ssn_tin_number;

    public $nationality;

    public $residence_permit;

    public $residence_permit_number;

    public $residence_permit_expiry_date;

    public $acknowledgment_of_risk;

    public $sustainability_acknowledgment;

    public $source_of_fund_text_answers = [];

    public $stepsStatus = [];

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
    }

    public function fetch($step)
    {
        $this->form = str_replace('-', '_', $this->forms[$step]);

        if ($this->form == 'source_of_income' || ($this->multiSteps == false && in_array('source_of_income', $this->forms))) {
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
                        $key = 'source_of_fund_answer_id';
                        $this->source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];

                        if ($answers[0]['answer_text']) {
                            $key = 'answer_text';
                            $this->source_of_fund_text_answers[$question_id][$answers[0]['source_of_fund_answer_id']] = $answers[0][$key];
                            $this->source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];
                        }
                    } else {
                        if (!isset($this->source_of_fund_multi_answers[$question_id])) {
                            $this->source_of_fund_multi_answers[$question_id] = [];
                        }

                        foreach ($answers as $answer) {
                            $this->source_of_fund_multi_answers[$question_id][] = (string) $answer['source_of_fund_answer_id'];
                            if ($answer['answer_text']) {
                                $this->source_of_fund_text_answers[$question_id][$answer['source_of_fund_answer_id']] = $answer['answer_text'];
                            }
                        }
                    }
                }
            }
        }

        if ($this->form == 'trading_experience' || ($this->multiSteps == false && in_array('trading_experience', $this->forms))) {
            $this->trading_experience_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::TRADING_EXPERIENCE);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::TRADING_EXPERIENCE)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->trading_experience_question->count() == 0) {
                $this->trading_experience_question = $this->user->application->userEligibility()
                    ->with(['asicQuestion.asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }])
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            $this->trading_experience_answers = $this->trading_experience_question
                ->whereNotNull('asic_answer_id')
                ->pluck('asic_answer_id', 'asic_question_id')
                ->toArray();

            foreach ($this->trading_experience_question as $question) {
                if (!blank($question->answer_text)) {
                    $this->shouldBeTextAnswers[] = $question->asic_answer_id;
                    $this->user_eligibility_text_answers[$question->asic_question_id] = $question->answer_text;
                }
            }

            $this->user_eligibility = [];

            foreach ($this->trading_experience_question as $question) {
                foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                    $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));
                    if ($translated_answers->isEmpty()) {
                        continue;
                    }

                    $this->user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility[$question->asic_question_id]['answer'][$answer->id] =
                        [
                            'question_answer' => $answer->question_answer,
                            'correct' => $answer->correct,
                            'is_text' => $answer->is_text,
                            'sort_order' => $answer->sort_order ?? 0,
                            'placeholder' => $answer->placeholder,
                            'score' => $answer->score ?? 0,
                        ];
                    }
                }
            }
        }

        if ($this->form == 'investment_knowledge' || !$this->multiSteps) {
            $this->investment_knowledge_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::INVESTMENT_KNOWLEDGE);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::INVESTMENT_KNOWLEDGE)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->investment_knowledge_question->count() == 0) {
                $this->investment_knowledge_question = $this->user->application->userEligibility()
                ->with(['asicQuestion.asicAnswer' => function ($subQuery) {
                    $subQuery->orderBy('sort_order');
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();
            }

            $this->investment_knowledge_answers = $this->investment_knowledge_question
                ->whereNotNull('asic_answer_id')
                ->pluck('asic_answer_id', 'asic_question_id')
                ->toArray();

            $this->user_eligibility_investment_knowledge = [];

            foreach ($this->investment_knowledge_question as $question) {
                foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                    $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));
                    if ($translated_answers->isEmpty()) {
                        continue;
                    }

                    $this->user_eligibility_investment_knowledge[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility_investment_knowledge[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility_investment_knowledge[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility_investment_knowledge[$question->asic_question_id]['answer'][$answer->id] =
                        [
                            'question_answer' => $answer->question_answer,
                            'correct' => $answer->correct,
                            'sort_order' => $answer->sort_order ?? 0,
                            'score' => $answer->score ?? 0,
                        ];
                    }
                }
            }
        }

        if ($this->form == 'ability_to_bear_losses' || !$this->multiSteps) {
            $this->ability_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::ABILITY_TO_BEAR_LOSSES);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::ABILITY_TO_BEAR_LOSSES)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->ability_question->count() == 0) {
                $this->ability_question = $this->user->application->userEligibility()
                ->with(['asicQuestion.asicAnswer' => function ($subQuery) {
                    $subQuery->orderBy('sort_order');
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();
            }

            $this->ability_answers = $this->ability_question
                ->whereNotNull('asic_answer_id')
                ->pluck('asic_answer_id', 'asic_question_id')
                ->toArray();

            $this->user_eligibility_ability_knowledge = [];

            foreach ($this->ability_question as $question) {
                foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                    $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));
                    if ($translated_answers->isEmpty()) {
                        continue;
                    }

                    $this->user_eligibility_ability_knowledge[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility_ability_knowledge[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility_ability_knowledge[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility_ability_knowledge[$question->asic_question_id]['answer'][$answer->id] =
                        [
                            'question_answer' => $answer->question_answer,
                            'correct' => $answer->correct,
                            'sort_order' => $answer->sort_order ?? 0,
                            'score' => $answer->score ?? 0,
                        ];
                    }
                }
            }
        }

        if ($this->form == 'documents' || !$this->multiSteps) {
            $this->user_identity_documents = $this->user->userDocument->pluck('path', 'type')->toArray();
            $this->id_card_number = $this->user->userExtra?->id_number;
        }

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            $this->trading_on_behalf = $this->user->userExtra?->trading_on_behalf;
            $this->show_beneficiary_name = $this->user->userExtra?->trading_on_behalf ? true : false;
            $this->show_political_position_name = $this->user->userExtra?->politically_person == '1' ? true : false;
            $this->show_political_position_confirm = isset($this->user->userExtra?->politically_person) && $this->user->userExtra?->politically_person == '0' ? true : false;
            $this->real_beneficiary_name = $this->user->userExtra?->real_beneficiary_name;
            $this->politically_person = $this->user->userExtra?->politically_person;
            $this->political_position = $this->user->userExtra?->political_position;
            $this->citizenship_confirmed_at = $this->user->userExtra?->citizenship_confirmed_at ? true : false;
            if ($this->user->userExtra?->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
        }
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

    public function mount(User $user, $multiSteps = true)
    {
        $this->user = $user;

        $this->id_wise_enabled = (bool) affiliate_config_key('idwise_enabled', $user->application->affiliateWebsite?->iso);

        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        $documentKeys = array_keys($this->user_documents);
        if (array_intersect(['id_card_1', 'id_card_2'], $documentKeys)) {
            $this->document_type = 'id_card';
        } elseif (array_intersect(['passport', 'optional_passport'], $documentKeys)) {
            $this->document_type = 'passport';
        } elseif (array_intersect(['drivers_1', 'drivers_2'], $documentKeys)) {
            $this->document_type = 'drivers_license';
        } elseif (array_intersect(['residence_permit'], $documentKeys)) {
            $this->document_type = 'residence_permit';
        }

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

        $this->nationality = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
            all: !$this->multiSteps
        );

        $this->genders = Gender::getGenders()->toArray();

        $this->affiliate_website_id = $user->application?->affiliate_website_id;

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_documents) > 0) {
            $this->docs_saved = true;
        }

        $this->forms = [
            'profile_information',
            'source_of_income',
            'trading_experience',
            'investment_knowledge',
            'ability_to_bear_losses',
            'documents',
            'terms_and_conditions',
        ];

        if ($this->id_wise_enabled && $multiSteps) {
            array_splice($this->forms, 5, 0, 'upload-options');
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
                        'documents',
                        'upload-options',
                    ]))->toArray()
            );
        }

        $this->form = $this->forms[$this->currentStep];
        $this->numberOfSteps = count($this->forms);

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength
        );

        $this->initUserValues($user);
    }

    private function initUserValues($user): void
    {
        // step 1  users table
        $this->first_name = $user->isAnonymous() ? null : $user->first_name;
        $this->second_name_en = $user->userExtra?->second_name_en;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->birthdate = $user->birthdate;
        $this->citizenship_id = $user->citizenship_id;
        $this->user_identity_documents = $this->user->userDocument->pluck('path', 'type')->toArray();
        $this->passport_number = $user->userExtra?->passport_id;
        $this->expiration_date_passport = $user->userExtra?->expiry_date;
        $this->country_of_tax_residence = $user->userExtra?->country_of_tax_residence;
        $this->residence_permit_expiry_date = $user->userExtra?->residence_permit_expiry_date;
        $this->residence_permit_number = $user->userExtra?->residence_permit_number;

        $this->has_ssn_tin_number = $user->userExtra?->ssn_tin_number ? true : false;
        $this->ssn_tin_number = $user->userExtra?->ssn_tin_number;
        $this->no_ssn_tin_reason = $user->userExtra?->no_ssn_tin_reason;
        $this->info_declaration = $user->userExtra?->info_declaration ? true : false;
        $this->contact_consent = $user->userExtra?->contact_consent ? true : false;
        $this->acknowledgment_of_risk = $user->userExtra?->acknowledgment_of_risk ? true : false;
        $this->sustainability_acknowledgment = $user->userExtra?->sustainability_acknowledgment ? true : false;

        // step 2  users table
        $this->place_of_residence = $user->country_id;
        $this->address = $this->user->address;
        // step 3 users table
        $phone = explode('-', $this->user->phone);
        $this->post_code = $phone[0] ?? '';
        $this->phone_number = $phone[1] ?? '';
        $userExtraDetails = $this->user->userExtra;
        $this->user_extra_id = $userExtraDetails ? $userExtraDetails->id : null;

        if ($userExtraDetails) {
            $this->first_name = $user->isAnonymous() ? null : $user->first_name;
            $this->last_name = $user->last_name;
            $this->email = $user->email;
            $this->gender_id = $user->gender_id;
            $this->birthdate = $user->birthdate;
            $this->country = $user->country_id;
            $this->citizenship = $user->citizenship_id;
            $this->address = $user->address;
            $this->city = $user->city;
        }

        $missing = $this->getMissingStrengthForms();

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $this->id_wise_enabled
        );

        $this->fetch($this->currentStep);
    }

    public function render()
    {
        if (!$this->user_extra_id) {
            $this->user_extra_id = $this->user->userExtra?->id;
        }

        $this->dispatch('DocumentReady');

        return view('components.kyc-profile-cyprus');
    }

    public function store()
    {
        $this->validate($this->stepRules());

        $user = $this->user;

        if ($this->form == 'profile_information' || !$this->multiSteps) {
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->citizenship_id = $this->citizenship_id;
            $user->email = $this->email;
            $user->address = $this->address;
            $user->city = $this->city;
            $user->phone = implode('-', [$this->post_code, $this->phone_number]);
            $user->birthdate = $this->birthdate;
            $user->country_id = $this->place_of_residence;
            $user->gender_id = $this->gender_id;

            $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
            $userExtra->first_name_en = $this->first_name;
            $userExtra->second_name_en = $this->second_name_en;
            $userExtra->last_name_en = $this->last_name;
            $userExtra->country_of_tax_residence = $this->country_of_tax_residence;

            if ($this->has_ssn_tin_number) {
                $userExtra->ssn_tin_number = $this->ssn_tin_number;
                $userExtra->no_ssn_tin_reason = null;
            } else {
                $userExtra->ssn_tin_number = null;
                $userExtra->no_ssn_tin_reason = $this->no_ssn_tin_reason;
            }

            $userExtra->info_declaration = $this->info_declaration;
            $userExtra->contact_consent = $this->contact_consent;
            $userExtra->acknowledgment_of_risk = $this->acknowledgment_of_risk;
            $userExtra->sustainability_acknowledgment = $this->sustainability_acknowledgment;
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

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            $user->userSourceOfFundAnswers()->delete();

            if ($this->source_of_fund_answers) {
                foreach ($this->source_of_fund_answers as $key => $value) {
                    $answer = explode('-', $key);
                    $questionId = $answer[1];
                    if ($value != null) {
                        $answerText = null;
                        if (isset($this->source_of_fund_text_answers[$questionId][$value])) {
                            $answerText = $this->source_of_fund_text_answers[$questionId][$value];
                        }

                        $to_insert = [
                            'source_of_fund_question_id' => $questionId,
                            'answer_text' => $answerText,
                            $answer[0] => $value ?: null,
                        ];
                        $user->userSourceOfFundAnswers()->updateOrCreate([
                            'source_of_fund_question_id' => $questionId,
                            $answer[0] => $value,
                        ], $to_insert);
                    } else {
                        $user->userSourceOfFundAnswers()->where('source_of_fund_question_id', $questionId)->delete();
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
                            // Get the text answer for this specific question and answer combination
                            $answerText = null;
                            if (isset($this->source_of_fund_text_answers[$question_id][$answer])) {
                                $answerText = $this->source_of_fund_text_answers[$question_id][$answer];
                            }

                            $to_insert = [
                                'source_of_fund_question_id' => $question_id,
                                'source_of_fund_answer_id' => $answer,
                                'answer_text' => $answerText,
                            ];
                            $user->userSourceOfFundAnswers()->updateOrCreate([
                                'source_of_fund_question_id' => $question_id,
                                'source_of_fund_answer_id' => $answer,
                            ], $to_insert);
                        }
                    }
                }
            }
          
            if ($user->userSourceOfFundAnswers()->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('source_of_income', $this->user);
            }

            if (!$this->multiSteps) {
                if ($this->checkRequiredFields($this->form)) {
                    // update strength after check required fields
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('source_of_income->' . $this->user->id, $this->user);
                } else {
                    Application::updateApplicationStrength('source_of_income->' . $this->user->id, $this->user, '0.5');
                }
            } else {
                $this->markStepCompleted();
                Application::updateApplicationStrength('source_of_income->' . $this->user->id, $this->user);
            }
        }

        if ($this->form == 'trading_experience' || !$this->multiSteps) {
            $questions_answers = [];
            foreach ($this->trading_experience_question as $eligibility) {
                $answers = $eligibility->asicQuestion?->asicAnswer;
                if (blank($answers)) {
                    continue;
                }
                
                foreach ($answers as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            foreach ($this->trading_experience_question as &$question) {
                if (isset($this->trading_experience_answers[$question->asic_question_id])) {
                    $question->asic_answer_id = $this->trading_experience_answers[$question->asic_question_id];
                    $question->answer_text = $this->user_eligibility_text_answers[$question->asic_question_id] ?? null;
                    $question->save();
                }
            }

            if ($user->application->userEligibility()->whereHas('asicAnswer')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('trading_experience', $this->user);
            }
        }

        if ($this->form == 'investment_knowledge' || !$this->multiSteps) {
            $questions_answers = [];
            foreach ($this->investment_knowledge_question as $eligibility) {
                $answers = $eligibility->asicQuestion?->asicAnswer;
                if (blank($answers)) {
                    continue;
                }
                foreach ($answers as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            foreach ($this->investment_knowledge_question as &$question) {
                if (isset($this->investment_knowledge_answers[$question->asic_question_id])) {
                    $question->asic_answer_id = $this->investment_knowledge_answers[$question->asic_question_id];
                    $question->save();
                }
            }

            if ($user->application->userEligibility()->whereHas('asicAnswer')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('investment_knowledge', $this->user);
            }
        }

        if ($this->form == 'ability_to_bear_losses' || !$this->multiSteps) {
            $questions_answers = [];
            foreach ($this->ability_question as $eligibility) {
                $answers = $eligibility->asicQuestion?->asicAnswer;
                if (blank($answers)) {
                    continue;
                }
                foreach ($answers as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            foreach ($this->ability_question as &$question) {
                if (isset($this->ability_answers[$question->asic_question_id])) {
                    $question->asic_answer_id = $this->ability_answers[$question->asic_question_id];
                    $question->save();
                }
            }

            if ($user->application->userEligibility()->whereHas('asicAnswer')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('ability_to_bear_losses', $this->user);
            }
        }
       
        if ($this->form == 'documents' || !$this->multiSteps) {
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

                $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
                $userExtra->id_number = $this->id_card_number;
                $userExtra->save();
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

                $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
                $userExtra->passport_id = $this->passport_number;
                $userExtra->expiry_date = $this->expiration_date_passport;
                $userExtra->save();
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

            if ($this->drivers_1) {
                $path = $this->storeFile($this->drivers_1, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'drivers_1',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['drivers_1'] = $path;
            }

            if ($this->drivers_2) {
                $path = $this->storeFile($this->drivers_2, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'drivers_2',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['drivers_2'] = $path;
            }

            if ($this->other_docs) {
                $path = $this->storeFile($this->other_docs, 'storage/user-documents');
                UserDocument::query()->create([
                    'user_id' => $user->id,
                    'path' => $path,
                    'type' => 'others',
                ]);
            }

            if ($this->residence_permit) {
                $path = $this->storeFile($this->residence_permit, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'residence_permit',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['residence_permit'] = $path;

                $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
                $userExtra->residence_permit_number = $this->residence_permit_number;
                $userExtra->residence_permit_expiry_date = $this->residence_permit_expiry_date;
                $userExtra->save();
            }

            $required_documents = array_filter([
                array_key_exists('passport', $this->user_identity_documents) ? 'passport' : null,
                array_key_exists('id_card_1', $this->user_identity_documents) ? 'id_card_1' : null,
                array_key_exists('id_card_2', $this->user_identity_documents) ? 'id_card_2' : null,
                array_key_exists('drivers_1', $this->user_identity_documents) ? 'drivers_1' : null,
                array_key_exists('drivers_2', $this->user_identity_documents) ? 'drivers_2' : null,
                array_key_exists('residence_permit', $this->user_identity_documents) ? 'residence_permit' : null,
                'utility_bill',
            ]);

            $this->user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $this->user->id, $user);
            }
        }

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            $this->user->userExtra->trading_on_behalf = $this->trading_on_behalf;
            $this->user->userExtra->real_beneficiary_name = $this->real_beneficiary_name;
            $this->user->userExtra->politically_person = $this->politically_person;
            $this->user->userExtra->political_position = $this->political_position;
            $this->user->userExtra->place_of_issue = $this->place_of_issue;
            $this->user->userExtra->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
            if ($this->user->userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
            $this->user->userExtra->save();

            if (isset($this->user->userExtra->trading_on_behalf, $this->user->userExtra->politically_person, $this->user->userExtra->citizenship_confirmed_at)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }
        }

        if ($this->currentStep == $this->numberOfSteps - 1 && $this->multiSteps) {
            $this->calculateApplicationQuestion();
        }
    }

    public function updatedTradingExperienceAnswers($value)
    {
        $answer = AsicAnswer::query()->where('id', $value)->first();

        if (!$answer) {
            return;
        }

        $questionId = $answer->asic_question_id;

        foreach ($this->shouldBeTextAnswers as $key => $aId) {
            $prevAnswer = AsicAnswer::find($aId);
            if ($prevAnswer && $prevAnswer->asic_question_id == $questionId) {
                unset($this->shouldBeTextAnswers[$key], $this->user_eligibility_text_answers[$questionId]);
            }
        }

        if ($answer->is_text) {
            $this->shouldBeTextAnswers[] = $answer->id;
        }
    }

    public function updatedSourceOfFundAnswers($value, $key)
    {
        $answer = SourceOfFundAnswer::query()->where('id', $value)->first();
        if ($answer && $answer->is_text) {
            if (!in_array($answer->source_of_fund_question_id, $this->shouldBeTextAnswersSource)) {
                $this->shouldBeTextAnswersSource[] = $answer->source_of_fund_question_id;
            }
        } else {
            $question_id = explode('-', $key)[1];
            $key = array_search($question_id, $this->shouldBeTextAnswersSource);
            if ($key !== false) {
                unset($this->shouldBeTextAnswersSource[$key], $this->source_of_fund_text_answers[$question_id]);
            }
        }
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

    public function uploadOptions($type = 'scan_qr')
    {
        $this->upload_type = $type;

        $this->next();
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
                } elseif (str()->contains($form_input_rules, 'required')) {
                    $form_required_fields[] = $form_input_name;
                }
            }
        }

        foreach ($form_required_fields as $form_required_field) {
            $form_mapping_field = $keys[$form_required_field] ?? $form_required_field;

            if (!empty($this->$form_required_field) || !empty($this->$form_mapping_field) &&
                ($this->user->$form_mapping_field || $this->user->userExtra?->$form_mapping_field)
            ) {
                $count++;
            }
        }

        $this->multiSteps = false;

        return $count >= count($form_required_fields);
    }

    private function stepRules($form = null)
    {
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'profile_information' => [
                'first_name' => 'required|string|alpha_spaces|max:50',
                'second_name_en' => 'nullable|string|alpha_spaces|max:50',
                'last_name' => 'required|string|alpha_spaces|max:50',
                'phone_number' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'post_code' => 'required|numeric',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
                'birthdate' => [
                    'nullable',
                    'date',
                    'date_format:Y-m-d',
                    'before:-18 years',
                    Rule::requiredIf($this->multiSteps),
                ],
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
                'country_of_tax_residence' => [
                    'nullable',
                    'numeric',
                    'exists:countries,id,deleted_at,NULL',
                    new AcceptedRegulationCountry(application: $this->user->application),
                    Rule::requiredIf($this->multiSteps)
                ],
                'address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'city' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'has_ssn_tin_number' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                'ssn_tin_number' => 'nullable|string|max:191|' . Rule::requiredIf($this->has_ssn_tin_number == '1'),
                'no_ssn_tin_reason' => [
                    'nullable',
                    'string',
                    'max:191',
                    Rule::requiredIf($this->has_ssn_tin_number == '0')
                ],
                'info_declaration' => [
                    'nullable',
                    'boolean',
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
                'contact_consent' => [
                    'nullable',
                    'boolean',
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
                'acknowledgment_of_risk' => [
                    'nullable',
                    'boolean',
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
                'sustainability_acknowledgment' => [
                    'nullable',
                    'boolean',
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
            ],
            'source_of_income' => [
                'source_of_fund_answers.*' => 'nullable',
                'source_of_fund_text_answers' => 'nullable|array',
                'source_of_fund_text_answers.*' => 'nullable|array',
                'source_of_fund_text_answers.*.*' => 'nullable|string|max:191',
            ],
            'trading_experience_answers' => [
                'trading_experience_answers.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'user_eligibility_text_answers.*' => 'nullable|string|max:191',
            ],
            'investment_knowledge_answers' => [
                'investment_knowledge_answers.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'ability_answers' => [
                'ability_answers.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'upload-options' => [
                'upload_type' => $this->id_wise_enabled && $this->multiSteps && !array_key_exists('id_card_1', $this->user_identity_documents) && !array_key_exists('id_card_2', $this->user_identity_documents) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'documents' => [
                // id_card
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'id_card'
                    && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents))),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                     Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'id_card'
                     && (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents))),
                'id_card_number' => 'nullable|string|max:191|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'id_card'),
                // passport
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'passport'
                    && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))),
                'optional_passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|',
                'passport_number' => 'nullable|unique:user_extras,passport_id,' . $this->user_extra_id . ',id,deleted_at,NULL|max:10|' .
                     Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'passport'),
                'expiration_date_passport' => 'nullable|date|date_format:Y-m-d|after:today|' .
                      Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'passport'),
                // drivers_license
                'drivers_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                   Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'drivers_license'
                   && (!$this->drivers_1 && !array_key_exists('drivers_1', $this->user_identity_documents))),
                'drivers_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'drivers_license'
                    && (!$this->drivers_2 && !array_key_exists('drivers_2', $this->user_identity_documents))),
                // residence_permit
                'residence_permit' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'residence_permit'
                    && (!$this->residence_permit && !array_key_exists('residence_permit', $this->user_identity_documents))),
                'residence_permit_number' => 'nullable|string|max:191|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->multiSteps && $this->document_type == 'residence_permit'),
                'residence_permit_expiry_date' => [
                    'nullable',
                    'date',
                    'date_format:Y-m-d',
                    'after:' . Carbon::now()->addMonths(6)->format('Y-m-d'),
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                        $this->multiSteps &&
                        $this->document_type == 'residence_permit'
                    ),
                ],
                // proof_of_residence
                'residence' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        $this->multiSteps
                            && (!$this->residence && !array_key_exists('utility_bill', $this->user_identity_documents))
                            && (($this->user->citizenship_id))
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

        if (!empty($this->source_of_fund_questions) &&
            ($this->form == 'source_of_income' || (!$this->multiSteps && in_array('source_of_income', $this->forms)))) {
            foreach ($this->source_of_fund_questions as $question) {
                $questionId = $question['id'];
                $isRequired = $question['is_required'] && $this->multiSteps;

                switch ($question['type']) {
                    case 'checkbox':
                        $this->source_of_fund_multi_answers[$questionId] =
                            isset($this->source_of_fund_multi_answers[$questionId])
                            && is_array($this->source_of_fund_multi_answers[$questionId])
                            ? $this->source_of_fund_multi_answers[$questionId]
                            : [];

                        foreach ($this->source_of_fund_multi_answers[$questionId] as $answerId => $answer) {
                            if ($answer === false) {
                                unset($this->source_of_fund_multi_answers[$questionId][$answerId]);
                            }
                        }

                        $rules['source_of_income']['source_of_fund_multi_answers.' . $questionId] = [
                            $isRequired ? 'required' : 'nullable',
                            'array',
                            'exists:source_of_fund_answers,id,deleted_at,NULL'
                        ];
                        $rules['source_of_income']['source_of_fund_multi_answers.' . $questionId . '.*'] = 'exists:source_of_fund_answers,id,deleted_at,NULL';

                        foreach ($this->source_of_fund_multi_answers[$questionId] as $answerId => $selected) {
                            $answer = \App\Models\SourceOfFundAnswer::find($answerId);
                            if ($answer && $answer->is_text) {
                                $rules['source_of_income']['source_of_fund_text_answers.' . $questionId . '.' . $answerId] = 'required|string|max:191';
                            }
                        }

                        break;

                    case 'radio':
                    case 'dropdown':
                        $rule = $isRequired ? 'required' : 'nullable';
                        if ($question['has_answer']) {
                            $rule .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                        }

                        $rules['source_of_income']['source_of_fund_answers.source_of_fund_answer_id-' . $questionId] = $rule;

                        $selectedAnswerId = $this->source_of_fund_answers['source_of_fund_answer_id-' . $questionId] ?? null;
                        if ($selectedAnswerId) {
                            $answer = SourceOfFundAnswer::find($selectedAnswerId);
                            if ($answer && $answer->is_text) {
                                $rules['source_of_income']['source_of_fund_text_answers.' . $questionId . '.' . $selectedAnswerId] = 'required|string|max:191';
                            }
                        }

                        break;

                    case 'text':
                        $rules['source_of_income']['source_of_fund_answers.answer_text-' . $questionId] =
                            $isRequired ? 'required|string|max:191' : 'nullable|string|max:191';

                        break;

                    case 'number':
                        $rules['source_of_income']['source_of_fund_answers.answer_text-' . $questionId] =
                            $isRequired ? 'required|numeric|min:1' : 'nullable|numeric|min:1';

                        break;
                }
            }
        }

        if ($this->form == 'trading_experience' || !$this->multiSteps) {
            foreach ($this->user_eligibility as $id => $q) {
                $rules['trading_experience']["trading_experience_answers.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);

                // Check if selected answer requires text input
                $selectedAnswerId = $this->trading_experience_answers[$id] ?? null;
                if ($selectedAnswerId) {
                    $answer = AsicAnswer::find($selectedAnswerId);
                    if ($answer && $answer->is_text) {
                        $rules['trading_experience']["user_eligibility_text_answers.$id"] = 'required|string|max:191';
                    }
                }
            }
        }

        if ($this->form == 'investment_knowledge' || !$this->multiSteps) {
            foreach ($this->user_eligibility_investment_knowledge as $id => $q) {
                $rules['investment_knowledge']["investment_knowledge_answers.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($this->form == 'ability_to_bear_losses' || !$this->multiSteps) {
            foreach ($this->user_eligibility_ability_knowledge as $id => $q) {
                $rules['ability_to_bear_losses']["ability_answers.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['terms_and_conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];

            foreach ($rules as $formName => $formRules) {
                if (is_array($formRules)) {
                    foreach ($formRules as $field => $rule) {
                        $oneStepRules[$field] = $rule;
                    }
                }
            }

            return $oneStepRules;
        }

        return $rules[$this->form] ?? [];
    }

    private function calculateSourceOfIncomeScore(): int
    {
        $score = 0;

        $questions = collect($this->source_of_fund_questions)->keyBy('id');

        // Single answers
        foreach ($this->source_of_fund_answers as $key => $answerId) {
            if (!$answerId) continue;

            $parts = explode('-', $key);
            if ($parts[0] !== 'source_of_fund_answer_id') continue;

            $questionId = $parts[1];
            $question = $questions->get((int) $questionId);
            if (!$question) continue;

            $answer = collect($question['answers'])->firstWhere('id', (int) $answerId);
            if ($answer) {
                $score += (float) ($answer['score'] ?? 0);
            }
        }

        // Multi answers
        foreach ($this->source_of_fund_multi_answers as $questionId => $answerIds) {
            $answerIds = array_filter($answerIds);
            if (empty($answerIds)) continue;

            $question = $questions->get((int) $questionId);
            if (!$question) continue;

            foreach ($answerIds as $answerId) {
                $answer = collect($question['answers'])->firstWhere('id', (int) $answerId);
                if ($answer) {
                    $score +=  $answer['score'] ?? 0;
                }
            }
        }

        return $score;
    }

    private function calculateQuestionBasedScore($questions1, $questions2, $questions3): int
    {
        $score = 0;

        //merge all questions
        $questions = collect($questions1)->merge($questions2)->merge($questions3);

        foreach ($questions as $eligibility) {
            $answerId = $eligibility->asic_answer_id; 

            if (! $answerId) {
                continue;
            }

            $answer = AsicAnswer::query()->where('id', $answerId)->first();

            if ($answer) {
                $score +=  $answer->score;
            }
        }

        return $score;
    }

    private function calculateApplicationQuestion()
    {
        $sourceOfIncomeScore = $this->calculateSourceOfIncomeScore();

        if ($sourceOfIncomeScore > 3 && $this->multiSteps) {
            $this->user->application->approved = Application::REJECTED;
            $this->user->application->completed = Application::NOT_COMPLETED;
            $this->user->application->save();

            $comment = trans('content.reason_client_failed_source_of_income');

            $this->createOrder($comment);
            
            return redirect()->route('dashboard'); 
        }

        $tradingExperienceQuestions  = $this->trading_experience_question;
        $investmentKnowledgeQuestions = $this->investment_knowledge_question;
        $abilityQuestions = $this->ability_question;

        $questionsScore = $this->calculateQuestionBasedScore($tradingExperienceQuestions, $investmentKnowledgeQuestions, $abilityQuestions);

        // Score range logic
        if ($questionsScore >= 0 && $questionsScore <= 14) {
            $this->user->application->approved = Application::REJECTED;
            $this->user->application->completed = Application::NOT_COMPLETED;
            $this->user->application->save();

            $comment = trans('content.reason_client_failed_knowledge');

            $this->createOrder($comment);
            
            return redirect()->route('dashboard'); 
        } elseif ($questionsScore >= 15 && $questionsScore <= 20) { 
            $this->user->userExtra->score_docs_signed_at = null;
            $this->user->userExtra->show_knowledge_score = true;
            $this->user->userExtra->save();
        } elseif ($questionsScore > 30) {
            // any score outside range — rejected
            $this->user->application->approved = Application::REJECTED;
            $this->user->application->completed = Application::NOT_COMPLETED;
            $this->user->application->save();

            $comment = trans('content.reason_client_failed_knowledge');

            $this->createOrder($comment);
            
            return redirect()->route('dashboard'); 
        }
    }

    private function createOrder($comment)
    {
        return Order::query()->create([
            'order_type_id' => OrderType::query()->where('key', 'application_verification')->value('id'),
            'user_id' => $this->user->id,
            'application_id' => $this->user->application_id,
            'role_id' => $this->user->role_id,
            'status' => Order::STATUS_REJECTED,
            'ip_address' => ip_address(),
            'executed_by' => $this->user->id,
            'comment' => $comment
        ]);
    }
}
