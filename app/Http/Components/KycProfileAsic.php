<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\KYCSubmission;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Country;
use Livewire\Component;
use App\Models\Province;
use App\Models\UserExtra;
use App\Models\UserTitle;
use App\Models\AsicAnswer;
use App\Rules\UniquePhone;
use App\Models\Application;
use Illuminate\Support\Arr;
use App\Models\AsicQuestion;
use App\Models\UserDocument;
use App\Rules\StrongPassword;
use App\Models\BusinessSector;
use App\Rules\UnsignedInteger;
use App\Models\Professionalism;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\SourceOfFundQuestion;
use App\Models\UserEligibilityTrial;
use Illuminate\Support\Facades\Mail;
use App\Traits\WithCustomFileUploads;
use App\Rules\AcceptedRegulationCountry;
use App\Models\PoliticallyPersonQuestion;
use App\Traits\RedirectsImpersonationUser;
use App\Libraries\ServicesApi\Sumsub\Sumsub;
use App\Models\AccountForm;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\QuestionDependency;
use App\Traits\HandlesKycStepNavigation;
use Carbon\Carbon;

/*
    Account type: Individual && Demo
    Entities: Asic
*/
class KycProfileAsic extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use KYCSubmission;
    use HandlesKycStepNavigation;

    public $currentStep = 0;

    public $numberOfSteps = 5;

    public $birthdate;

    public $form;

    public $forms;

    public $is_user;

    public $today_trials;

    public $app_strength;

    public $user;

    public $password = '';

    public $userTitles;

    public $countries;

    public $nationalities;

    public $user_extra_id;

    public $professionalisms;

    public $professionalism_titles;

    public $employment_data;

    public $business_province_id;

    public $business_country;

    public $business_city;

    public $business_provinces_ids;

    public $user_identity_documents;

    public $affiliate_website_id;

    public $residence;

    public $other_document;

    public $auCountryId;

    public $professionalism_fields = [];

    public $first_name;

    public $province;

    public $last_name;

    public $email;

    public $provinces_ids;

    public $post_code;

    public $phone_number;

    public $user_title_id;

    public $citizenship_id;

    public $place_of_residence;

    public $zip_code;

    public $city;

    public $expiry_date;

    public $address;

    public $country_id;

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

    public $politically_person;

    public $show_political_position_confirm;

    public $politically_exposed_confirm;

    public $term_agrement;

    public $front_id;

    public $back_id;

    public $drivers_1;

    public $drivers_2;

    public $accessToken;

    public $externalUserId;

    public $apiUrl;

    public $contact_method = [];

    public $passport;

    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $source_of_fund_multi_answers = [];

    public $politically_person_questions = [];

    public $politically_person_answers = [];

    public $politically_person_multi_answers = [];

    // eligibility questions
    public $eligibility_question;

    public $target_market_determination_question;

    public $questionnaire_for_client_risk;

    public $user_trial;

    public $user_eligibility = [];

    public $user_eligibility_new = [];

    public $user_eligibility_risk = [];

    public $user_eligibility_answers = [];

    public $user_eligibility_answers_new = [];

    public $user_eligibility_answers_risk = [];

    public $passed_user_eligibility;

    public $passed_user_eligibility_new;

    public $passed_user_eligibility_risk;

    public $pass = true;

    public $app_verification = 1;

    public $id_wise_enabled = false;

    public $order_documents = [];

    public $types = [];

    public $shouldBeTextAnswers = [];

    public $shouldBeTextAnswersRisk = [];

    public $user_eligibility_text_answers = [];

    public $user_eligibility_text_answers_risk = [];

    public $errorMessage = false;

    public $disabledQuestions = false;

    public $show_beneficiary_name = false;

    public $real_beneficiary_name;

    public $show_political_position_name;

    public $political_position;

    public $citizenship_confirmed_at;

    public $cfd_trading_knowledge = null;

    public $stepsStatus = [];

    public function fetch($step)
    {
        $this->form = str_replace('-', '_', $this->forms[$step]);

        // fetch data based on step
        if ($this->form == 'profile_information' || !$this->multiSteps) {
            $this->countries = resolve(CountryRepositoryInterface::class)->getAllActiveCountriesPluckNameAndId(
                all: !$this->multiSteps
            );

            $this->nationalities = resolve(CountryRepositoryInterface::class)->getAllActiveCitizenshipsPluckNameAndId(
                all: !$this->multiSteps
            );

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
                $this->professionalism_fields = $this->professionalism_titles[$key];
            }
        }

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

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            $politically_person = PoliticallyPersonQuestion::getTranslatedContent(PoliticallyPersonQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(), session('locale'));
            foreach ($politically_person as $question) {
                $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
                $this->politically_person_questions[] = $question->toArray();
            }

            $user_answers = $this->user->userPoliticallyPersonAnswers->groupBy('kyc_questionnaire_id');
            if ($user_answers) {
                foreach ($user_answers as $question_id => $answers) {
                    if (count($answers) == 1 && $answers[0]->politicallyPersonQuestion->type != 'checkbox') {
                        $key = ($answers[0]['answer_text'] ? 'answer_text' : 'kyc_questionnaire_answer_id');
                        $this->politically_person_answers[$key . '-' . $question_id] = $answers[0][$key];
                    } else {
                        foreach ($answers as $answer) {
                            $this->politically_person_multi_answers[$question_id][$answer['kyc_questionnaire_answer_id']] = $answer['kyc_questionnaire_answer_id'];
                        }
                    }
                }
            }
        }

        if ($this->form == 'client_eligibility' || ($this->multiSteps == false && in_array('client_eligibility', $this->forms))) {
            $this->passed_user_eligibility = $this->app_strength['strength_data']['client_eligibility'] ?? [];

            // check if the client in the new questions (V3)
            $questionsType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
            $trialType = UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST;

            $this->eligibility_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                    $query->where('type', $questionsType)
                        ->orWhere('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                        ->orWhere('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'type')
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderByRaw("FIELD(asic_question_type, '" . AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST . "', '" . AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST . "')")
                ->orderBy('asic_question_sort_order')
                ->get();

            // if ELIGIBILITY_ASSESSMENT_TEST not found, so check for old questions (V2)
            if ($this->eligibility_question->count() == 0) {
                $questionsType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD;
                $trialType = UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST;

                $this->eligibility_question = $this->user->application->userEligibility()
                    ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                        $query->where('type', $questionsType)
                            ->orWhere('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD);
                    })
                    ->with(['asicQuestion' => function ($query) {
                        $query->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD)
                            ->orWhere('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD)
                        ->with(['asicAnswer' => function ($subQuery) {
                            $subQuery->orderBy('sort_order');
                        }]);
                    }])
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            //  if there is no new questions, so the client in oldest questions (V1)
            if ($this->eligibility_question->count() == 0) {
                $questionsType = AsicQuestion::KYC;
                $trialType = UserEligibilityTrial::KYC;
                $this->eligibility_question = $this->user->application->userEligibility()
                    ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                        $query->where('type', $questionsType);
                    })
                    ->with(['asicQuestion' => function ($query) {
                        $query->where('type', AsicQuestion::KYC)
                        ->with(['asicAnswer' => function ($subQuery) {
                            $subQuery->orderBy('sort_order');
                        }]);
                    }])
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            $this->user_trial = UserEligibilityTrial::query()
                    ->firstOrCreate([
                        'application_id' => $this->user->application_id,
                        'type' => $trialType,
                    ], [
                        'count' => 0,
                    ]);

            if ($this->user_trial?->count >= 3 && $this->multiSteps) {
                $this->pass = false;
                $this->errorMessage = true;
            } else {
                if ($this->user_trial?->count == 2 && now() <= Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'))) {
                    $this->today_trials = false;
                } else {
                    $this->today_trials = true;
                }
            }

            $this->user_eligibility_answers = $this->eligibility_question
                    ->whereNotNull('asic_answer_id')
                    ->pluck('asic_answer_id', 'asic_question_id')
                    ->toArray();

            $this->user_eligibility = [];

            foreach ($this->eligibility_question as $question) {
                if (!blank($question->answer_text)) {
                    $this->shouldBeTextAnswers[] = $question->asic_answer_id;
                    $this->user_eligibility_text_answers[$question->asic_question_id] = $question->answer_text;
                }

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
                            'sort_order' => $answer->sort_order ?? 0,
                            'is_text' => $answer->is_text,
                        ];
                    }
                }
            }
        }

        if ($this->form == 'target_market_determination' || ($this->multiSteps == false && in_array('target_market_determination', $this->forms))) {
            $this->passed_user_eligibility_new = $this->app_strength['strength_data']['target_market_determination'];

            $this->target_market_determination_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->target_market_determination_question->count() == 0) {
                $this->target_market_determination_question = $this->user->application->userEligibility()
                    ->whereHas('asicQuestion', function ($query) {
                        $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_OLD);
                    })
                    ->with(['asicQuestion' => function ($query) {
                        $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_OLD)
                        ->with(['asicAnswer' => function ($subQuery) {
                            $subQuery->orderBy('sort_order');
                        }]);
                    }])
                    ->take(10)
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            $this->user_eligibility_answers_new = $this->target_market_determination_question
                    ->whereNotNull('asic_answer_id')
                    ->pluck('asic_answer_id', 'asic_question_id')
                    ->toArray();

            $this->user_eligibility_new = [];

            foreach ($this->target_market_determination_question as $question) {
                foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                    $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));

                    if ($translated_answers->isEmpty()) {
                        continue;
                    }

                    $this->user_eligibility_new[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility_new[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility_new[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility_new[$question->asic_question_id]['answer'][$answer->id] =
                        [
                            'question_answer' => $answer->question_answer,
                            'correct' => $answer->correct,
                            'sort_order' => $answer->sort_order ?? 0,
                        ];
                    }
                }
            }
        }

        if ($this->form == 'questionnaire_for_client_risk' || ($this->multiSteps == false && in_array('questionnaire_for_client_risk', $this->forms))) {
            $this->passed_user_eligibility_risk = $this->app_strength['strength_data']['questionnaire_for_client_risk'];

            $this->questionnaire_for_client_risk = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->questionnaire_for_client_risk->count() == 0) {
                $this->questionnaire_for_client_risk = $this->user->application->userEligibility()
                    ->with(['asicQuestion.asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }])
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            $this->user_eligibility_answers_risk = $this->questionnaire_for_client_risk
                    ->whereNotNull('asic_answer_id')
                    ->pluck('asic_answer_id', 'asic_question_id')
                    ->toArray();

            $this->user_eligibility_risk = [];

            foreach ($this->questionnaire_for_client_risk as $question) {
                if (!blank($question->answer_text)) {
                    $this->shouldBeTextAnswersRisk[] = $question->asic_answer_id;
                    $this->user_eligibility_text_answers_risk[$question->asic_question_id] = $question->answer_text;
                }

                foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                    $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));

                    if ($translated_answers->isEmpty()) {
                        continue;
                    }

                    $this->user_eligibility_risk[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility_risk[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility_risk[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility_risk[$question->asic_question_id]['answer'][$answer->id] = [
                            'question_answer' => $answer->question_answer,
                            'correct' => $answer->correct,
                            'is_text' => $answer->is_text,
                            'sort_order' => $answer->sort_order ?? 0,
                        ];
                    }
                }
            }
        }
    }

    public function getProvincesProperty()
    {
        if ($this->place_of_residence) {
            $this->provinces_ids = [];
            $provinces = Province::getTranslatedContent(Province::query()->where('country_id', $this->place_of_residence)->get(), session('locale'));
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
     * Override trait's next() to add ASIC-specific eligibility checks.
     */
    public function next(): void
    {
        $this->redirectIfNotAllowed();

        $this->store();

        // ASIC-specific: Block progression if eligibility checks fail
        if ($this->multiSteps) {
            if ($this->form == 'client_eligibility' && !$this->pass) {
                return;
            }

            if ($this->form == 'target_market_determination' && !$this->pass) {
                return;
            }

            if ($this->form == 'questionnaire_for_client_risk' && !$this->pass) {
                return;
            }
        }

        $maxStep = $this->getMaxStepIndex();

        if ($this->currentStep < $maxStep) {
            $this->currentStep++;
            $this->form = $this->forms[$this->currentStep] ?? $this->form;
            $this->fetchStepData($this->currentStep);
        }
    }

    public function mount(User $user, $multiSteps = true)
    {
        $this->multiSteps = $multiSteps;

        $this->user = $user->loadMissing([
            'application',
            'userExtra',
            'userCitizenship',
            'country',
            'userPoliticallyPersonAnswers'
        ]);

        $this->affiliate_website_id = $user->application?->affiliate_website_id;
        $this->is_user = auth()->user()?->can('access-user-account');
        $this->app_strength = Application::getApplicationStrength($this->user);
        $this->auCountryId = Country::query()->where('country_code', 'AU')->value('id');

        $this->order_documents = UserDocument::query()
            ->where('user_id', $this->user->id)
            ->whereHas('documentType', function ($query) {
                $query->whereIn('key', [...UserDocument::$wholesale_documents, ...UserDocument::$sophisticated_documents]);
            })
            ->with('documentType')
            ->get();

        $this->types = UserDocument::$document_types;

        if (!in_array(auth()->user()?->role?->name, Role::$client_roles)
            && (auth()->user()?->cannot('edit-manage_application')
                || (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && !$user->application->canBeEditable()))) {
            $this->app_verification = 0;
        }

        $strength_data = $this->app_strength['strength_data'] ?? [];

        // base forms
        $this->forms = [
            'profile_information',
            'client_eligibility',
            'employment_information',
            'terms_and_conditions',
        ];

        // check for old clients
        if (array_key_exists('questionnaire_for_client_risk', $strength_data)) {
            // push after client_eligibility
            if ($index = array_search('client_eligibility', $this->forms) !== false) {
                array_splice($this->forms, $index + 1, 0, 'questionnaire_for_client_risk');
            }
        }

        if (array_key_exists('target_market_determination', $strength_data)) {
            // push after client_eligibility
            if ($index = array_search('client_eligibility', $this->forms) !== false) {
                array_splice($this->forms, $index + 1, 0, 'target_market_determination');
            }
        }

        if (array_key_exists('source_of_income', $strength_data)) {
            //check if questionnaire_for_client_risk exists push source_of_income after it else push after client_eligibility
            if ($index = array_search('questionnaire_for_client_risk', $this->forms) !== false) {
                array_splice($this->forms, $index + 1, 0, 'source_of_income');
            } else {
                if ($index = array_search('client_eligibility', $this->forms) !== false) {
                    array_splice($this->forms, $index + 1, 0, 'source_of_income');
                }
            }
        }

        $source_of_fund = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->pluck('id')->toArray();

        $del_val = 'source_of_income';
        if (!$source_of_fund) {
            if ($key = array_search($del_val, $this->forms)) {
                array_splice($this->forms, $key, 1);
            }
        }
        $kyc_party = false;

        if ($multiSteps && affiliate_config_key('sumsub_enabled', $this->user->application->affiliateWebsite?->iso)) {
            $this->forms[] = 'sumsub';

            $sumsubService = new Sumsub();

            // make an applicant request
            $this->apiUrl = $sumsubService->uriService ?? null;

            $this->externalUserId = $sumsubService->getExternalUserId();
            $this->accessToken = $sumsubService->getAccessToken($this->externalUserId);

            if ($this->apiUrl && $this->externalUserId && $this->accessToken) {
                $kyc_party = true;
            }
        }

        if (!$kyc_party) {
            $this->forms = array_merge($this->forms, [
                'documents',
            ]);
        }

        $this->forms[] = 'contact_method';

        if (has_mobile_token()) {
            $this->forms = array_values(
                collect($this->forms)
                    ->reject(fn ($form) => in_array($form, [
                        'documents',
                        'sumsub',
                    ]))
                    ->toArray()
            );
        }

        $this->form = $this->forms[$this->currentStep];

        $this->numberOfSteps = count($this->forms);

        $this->cfd_trading_knowledge = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => [
                'key' => [
                    'cfd-trading-knowledge-individual',
                ],
            ],
            'where_json_contains' => [
                'countries' => [
                    'all', $user->country_id
                ]
            ],
        ]), session('locale'))->pluck('file', 'name')->first();

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength
        );

        $this->initUserValues($user);
    }

    private function initUserValues($user)
    {
        // step 1  users table
        $this->first_name = $user->isAnonymous() ? null : $user->first_name;
        $this->last_name = $user->last_name;
        $this->email = $user->email;
        $this->birthdate = $user->birthdate;
        $this->citizenship_id = $user->citizenship_id;
        $this->user_identity_documents = $this->user->userDocument->pluck('path', 'type')->toArray();
        // step 2  users table
        $this->place_of_residence = $user->country_id;
        $this->city = $user->city;
        $this->zip_code = $user->zip_code;
        $this->address = $this->user->address;
        // step 3 users table
        $phone = explode('-', $this->user->phone);
        $this->post_code = $phone[0] ?? '';
        $this->phone_number = $phone[1] ?? '';
        $userExtraDetails = $this->user->userExtra;
        $this->user_extra_id = $userExtraDetails ? $userExtraDetails->id : null;

        if ($userExtraDetails) {
            $this->user_title_id = $userExtraDetails->user_title_id;
            $this->expiry_date = $userExtraDetails->expiry_date;
            $this->job_title = $userExtraDetails->job_title;
            $this->business_sector = $userExtraDetails->business_sector_id;
            $this->business_facility_name = $userExtraDetails->institution_name;
            $this->business_nature = $userExtraDetails->business_nature;
            $this->business_country = $userExtraDetails->business_country_id;
            $this->business_city = $userExtraDetails->business_city;
            $this->business_address = $userExtraDetails->business_address;
            $this->business_province_id = $userExtraDetails->business_province_id;
            $this->educational_major = $userExtraDetails->educational_major;
            $this->province = $userExtraDetails->province_id;
            $this->professionalism = $userExtraDetails->professionalism_id ?? ($this->professionalisms[0]['id'] ?? null);
            $this->employment_source_of_fund = $userExtraDetails->employment_source_of_fund;
            $this->trading_on_behalf = $userExtraDetails->trading_on_behalf;
            $this->politically_person = $userExtraDetails->politically_person;
            $this->show_beneficiary_name = $userExtraDetails->trading_on_behalf ? true : false;
            $this->real_beneficiary_name = $userExtraDetails->real_beneficiary_name;
            $this->show_political_position_name = $userExtraDetails->politically_person == '1' ? true : false;
            $this->political_position = $userExtraDetails->political_position;
            $this->citizenship_confirmed_at = $userExtraDetails->citizenship_confirmed_at ? true : false;
            $this->contact_method = $userExtraDetails->contact_method ?? [];
            if ($userExtraDetails->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
            $this->show_political_position_confirm = isset($userExtraDetails->politically_person) && $userExtraDetails->politically_person == '0' ? true : false;
        }

        $missing = $this->getMissingStrengthForms();

        $sumsub_enabled = affiliate_config_key('sumsub_enabled', $this->user->application->affiliateWebsite?->iso) ?? false;

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $sumsub_enabled
        );

        $this->fetch($this->currentStep);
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

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-profile-asic');
    }

    public function store()
    {
        $this->validate($this->stepRules());

        $user = $this->user;
        $userExtraDetails = UserExtra::firstOrNew(['user_id' => $user->id]);

        if ($this->form == 'profile_information' || !$this->multiSteps) {
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->citizenship_id = $this->citizenship_id;
            $user->email = $this->email;
            $user->address = $this->address;
            $user->city = $this->city;
            $user->zip_code = $this->zip_code;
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
            $userExtraDetails->user_title_id = $this->user_title_id;
            $userExtraDetails->save();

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

        if ($this->form == 'client_eligibility' || ($this->multiSteps == false && in_array('client_eligibility', $this->forms))) {
            $questions_answers = [];
            foreach ($this->eligibility_question as $eligibility) {
                foreach ($eligibility->asicQuestion->asicAnswer as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            if ($eligibility->asicQuestion->type == AsicQuestion::KYC) {
                $required_correct_answers = ceil(count($this->eligibility_question) / 2);
                $correct_answers_count = 0;
                foreach ($this->user_eligibility_answers as $question_id => $answer_id) {
                    if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                        $correct_answers_count++;
                    }
                }

                if ($this->user_eligibility_answers && $correct_answers_count < $required_correct_answers) {
                    if ($this->is_user) {
                        $this->user_trial?->increment('count');
                    }

                    $random_questions = AsicQuestion::query()
                        ->where('type', AsicQuestion::KYC)
                        ->inRandomOrder()
                        ->take(5)
                        ->orderBy('sort_order')
                        ->pluck('id')
                        ->toArray();

                    $i = 0;
                    foreach ($this->eligibility_question as &$eligibility) {
                        $eligibility->asic_answer_id = null;
                        $eligibility->asic_question_id = $random_questions[$i++];
                        $eligibility->save();
                    }

                    $this->today_trials = ($this->user_trial && $this->user_trial?->count <= 2) || now() > Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'));

                    if ($this->user_trial?->count >= 3 && $this->multiSteps) {
                        $this->pass = false;
                        $this->errorMessage = true;
                    } else {
                        if ($this->user_trial?->count == 2 && now() <= Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'))) {
                            $this->today_trials = false;
                        } else {
                            $this->today_trials = true;
                        }
                    }

                    $this->user_eligibility = [];
                    $this->user_eligibility_answers = [];

                    foreach ($this->eligibility_question as $question) {
                        foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                            $this->user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                            foreach ($translated_question->getTranslatedAsicAnswer(session('locale')) as $answer) {
                                $this->user_eligibility[$question->asic_question_id]['answer'][$answer->id] =
                                [
                                    'question_answer' => $answer->question_answer,
                                    'correct' => $answer->correct,
                                    'sort_order' => $answer->sort_order ?? 0,
                                    'is_text' => $answer->is_text,
                                ];
                            }
                        }
                    }

                    $hasDataKyc = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::KYC);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataKyc) {
                        Application::updateApplicationStrength('client_eligibility', $this->user, '0');
                    }

                    Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

                    $this->pass = false;
                } else {
                    foreach ($this->eligibility_question as &$question) {
                        if (isset($this->user_eligibility_answers[$question->asic_question_id])) {
                            $question->asic_answer_id = $this->user_eligibility_answers[$question->asic_question_id];
                            $question->answer_text = $this->user_eligibility_text_answers[$question->asic_question_id] ?? null;
                            $question->save();
                        }
                    }

                    $hasDataKyc = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::KYC);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataKyc) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('client_eligibility', $this->user);
                    }
                    $this->pass = true;
                }
            }

            if (in_array($eligibility->asicQuestion->type, [AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD, AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD])) {
                $required_correct_answers = 4;
                $correct_answers_count = 0;
                foreach ($this->user_eligibility_answers as $question_id => $answer_id) {
                    if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                        $correct_answers_count++;
                    }
                }

                if ($this->user_eligibility_answers && $correct_answers_count < $required_correct_answers) {
                    if ($this->is_user) {
                        $this->user_trial?->increment('count');
                    }

                    $random_questions = AsicQuestion::query()
                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD)
                        ->inRandomOrder()
                        ->take(6)
                        ->orderBy('sort_order')
                        ->pluck('id')
                        ->toArray();

                    $i = 0;
                    foreach ($this->eligibility_question as &$eligibility) {
                        $eligibility->asic_answer_id = null;
                        $eligibility->asic_question_id = $random_questions[$i++];
                        $eligibility->save();
                    }

                    $this->today_trials = ($this->user_trial && $this->user_trial?->count <= 2) || now() > Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'));

                    if ($this->user_trial?->count >= 3 && $this->multiSteps) {
                        $this->pass = false;
                        $this->errorMessage = true;
                    } else {
                        if ($this->user_trial?->count == 2 && now() <= Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'))) {
                            $this->today_trials = false;
                        } else {
                            $this->today_trials = true;
                        }
                    }

                    $this->user_eligibility = [];
                    $this->user_eligibility_answers = [];

                    foreach ($this->eligibility_question as $question) {
                        foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                            $this->user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                            foreach ($translated_question->getTranslatedAsicAnswer(session('locale')) as $answer) {
                                $this->user_eligibility[$question->asic_question_id]['answer'][$answer->id] =
                                [
                                    'question_answer' => $answer->question_answer,
                                    'correct' => $answer->correct,
                                    'sort_order' => $answer->sort_order ?? 0,
                                    'is_text' => $answer->is_text,
                                ];
                            }
                        }
                    }

                    $hasDataClientEligibility = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataClientEligibility) {
                        Application::updateApplicationStrength('client_eligibility', $this->user, '0');
                    }

                    Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

                    $this->pass = false;
                } else {
                    foreach ($this->eligibility_question as &$question) {
                        if (isset($this->user_eligibility_answers[$question->asic_question_id])) {
                            $question->asic_answer_id = $this->user_eligibility_answers[$question->asic_question_id];
                            $question->answer_text = $this->user_eligibility_text_answers[$question->asic_question_id] ?? null;
                            $question->save();
                        }
                    }

                    $hasDataClientEligibility = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataClientEligibility) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('client_eligibility', $this->user);
                    }

                    $this->pass = true;
                }
            }

            if (in_array($eligibility->asicQuestion->type, [AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST, AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST])) {
                $required_correct_answers = 8;
                $correct_answers_count = 0;

                foreach ($this->user_eligibility_answers as $question_id => $answer_id) {
                    if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                        $correct_answers_count++;
                    }
                }

                if ($this->user_eligibility_answers && $correct_answers_count < $required_correct_answers) {
                    if ($this->is_user && $this->user_trial) {
                        $this->user_trial?->increment('count');
                    }

                    $random_questions = AsicQuestion::query()
                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                        ->inRandomOrder()
                        ->whereNotIn('id', $this->eligibility_question->pluck('asic_question_id')->toArray())
                        ->take(8)
                        ->select('id', 'sort_order', 'type')
                        ->union(
                            AsicQuestion::query()
                                ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST)
                                ->inRandomOrder()
                                ->take(2)
                                ->select('id', 'sort_order', 'type')
                        )
                        ->orderByRaw("FIELD(type, '" . AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST . "', '" . AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST . "')")  // Type order
                        ->orderBy('sort_order')
                        ->pluck('id')
                        ->toArray();

                    $i = 0;
                    foreach ($this->eligibility_question as &$eligibility) {
                        $eligibility->asic_answer_id = null;
                        $eligibility->asic_question_id = $random_questions[$i++];
                        $eligibility->save();
                    }

                    if ($this->is_user && $this->user_trial?->count >= 3) {
                        $this->user->application->approved = '-1';
                        $this->user->application->completed = '0';
                        $this->user->application->save();

                        $comment = trans('content.reason_client_failed_eligibility');

                        $this->createOrder($comment);

                        $this->pass = false;
                        $this->errorMessage = true;
                    }

                    if ($this->user_trial?->count == 2 && now() <= Carbon::parse($this->user_trial?->updated_at)->addDay()->setTimezone(config('app.timezone'))) {
                        $this->today_trials = false;
                    } else {
                        $this->today_trials = true;
                    }

                    $this->user_eligibility = [];
                    $this->user_eligibility_answers = [];

                    foreach ($this->eligibility_question as $question) {
                        foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                            $this->user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                            foreach ($translated_question->getTranslatedAsicAnswer(session('locale')) as $answer) {
                                $this->user_eligibility[$question->asic_question_id]['answer'][$answer->id] =
                                    [
                                        'question_answer' => $answer->question_answer,
                                        'correct' => $answer->correct,
                                        'sort_order' => $answer->sort_order ?? 0,
                                        'is_text' => $answer->is_text,
                                    ];
                            }
                        }
                    }

                    $hasDataClientEligibilityTest = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataClientEligibilityTest) {
                        Application::updateApplicationStrength('client_eligibility', $this->user, '0');
                    }

                    Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

                    $this->pass = false;
                } else {
                    foreach ($this->eligibility_question as &$question) {
                        if (isset($this->user_eligibility_answers[$question->asic_question_id])) {
                            $question->asic_answer_id = $this->user_eligibility_answers[$question->asic_question_id];
                            $question->answer_text = $this->user_eligibility_text_answers[$question->asic_question_id] ?? null;
                            $question->save();
                        }
                    }

                    if ($this->is_user && $this->user_trial) {
                        //The user answered all questions correctly on the first attempt
                        $this->user_trial->count = UserEligibilityTrial::FIRST_ATTEMPT;
                        $this->user_trial->save();
                    }

                    $hasDataClientEligibilityTest = $user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataClientEligibilityTest) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('client_eligibility', $this->user);
                    }

                    $this->pass = true;
                }
            }
        }

        if ($this->form == 'target_market_determination' || ($this->multiSteps == false && in_array('target_market_determination', $this->forms))) {
            $questions_answers = [];
            foreach ($this->target_market_determination_question as $eligibility) {
                foreach ($eligibility->asicQuestion->asicAnswer as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            $required_correct_answers = ceil(count($this->target_market_determination_question));
            $correct_answers_count = 0;

            foreach ($this->user_eligibility_answers_new as $question_id => $answer_id) {
                if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                    $correct_answers_count++;
                }
            }

            $dependencies = QuestionDependency::query()
                ->whereIn('question_id', array_keys($this->user_eligibility_answers_new))
                ->whereIn('answer_id', array_values($this->user_eligibility_answers_new))
                ->get();

            if ($dependencies->isNotEmpty()) {
                foreach ($dependencies as $dependency) {
                    $first_question = $dependency->dependent_question_id;
                    $second_question = $dependency->dependent_question_id_second;

                    if ($first_question && !$second_question) {
                        if (isset($this->user_eligibility_answers_new[$first_question])
                            && $this->user_eligibility_answers_new[$first_question] == $dependency->dependent_answer_id) {
                            $correct_answers_count--;
                        }
                    }

                    if ($first_question && $second_question) {
                        if (isset($this->user_eligibility_answers_new[$first_question])
                            && $this->user_eligibility_answers_new[$first_question] == $dependency->dependent_answer_id
                            && isset($this->user_eligibility_answers_new[$second_question])
                            && $this->user_eligibility_answers_new[$second_question] == $dependency->dependent_answer_id_second) {
                            $correct_answers_count--;
                        }
                    }
                }
            }

            if ($correct_answers_count != count($this->target_market_determination_question) && $this->multiSteps) {
                foreach ($this->target_market_determination_question as &$question) {
                    if (isset($this->user_eligibility_answers_new[$question->asic_question_id])) {
                        $question->asic_answer_id = $this->user_eligibility_answers_new[$question->asic_question_id];
                        $question->answer_text = $this->user_eligibility_text_answers[$question->asic_question_id] ?? null;
                        $question->save();
                    }
                }

                if ($this->is_user) {
                    $this->user->application->approved = '-1';
                    $this->user->application->completed = '0';
                    $this->user->application->save();

                    $comment = trans('content.reason_failed_target_market_determination');

                    $this->createOrder($comment);
                }

                $this->pass = false;
                $this->errorMessage = true;

                return redirect()->back()->with('error', __('messages.based_on_your_selection_tmd'));
            } else {
                foreach ($this->target_market_determination_question as &$question) {
                    if (isset($this->user_eligibility_answers_new[$question->asic_question_id])) {
                        $question->asic_answer_id = $this->user_eligibility_answers_new[$question->asic_question_id];
                        $question->save();
                    }
                }

                $hasDataTmd = $user->application
                    ->userEligibility()
                    ->whereHas('asicQuestion', function ($q) {
                        $q->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION);
                        $q->orWhere('type', AsicQuestion::TARGET_MARKET_DETERMINATION_OLD);
                    })
                    ->where(function ($q) {
                        $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                    })
                    ->exists();

                if ($hasDataTmd) {
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('target_market_determination', $this->user);
                }

                $this->pass = true;
            }
        }

        if ($this->form == 'questionnaire_for_client_risk' || ($this->multiSteps == false && in_array('questionnaire_for_client_risk', $this->forms))) {
            $questions_answers = [];
            foreach ($this->questionnaire_for_client_risk as $eligibility) {
                foreach ($eligibility->asicQuestion->asicAnswer as $item) {
                    $questions_answers[$eligibility->asicQuestion->id][$item->id] = $item->correct;
                }
            }

            foreach ($this->questionnaire_for_client_risk as &$question) {
                if (isset($this->user_eligibility_answers_risk[$question->asic_question_id])) {
                    $question->asic_answer_id = $this->user_eligibility_answers_risk[$question->asic_question_id];
                    $question->answer_text = $this->user_eligibility_text_answers_risk[$question->asic_question_id] ?? null;
                    $question->save();
                }
            }

            $hasDataRisk = $user->application
                ->userEligibility()
                ->whereHas('asicQuestion', function ($q) {
                    $q->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK);
                })
                ->where(function ($q) {
                    $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                })
                ->exists();

            if ($hasDataRisk) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('questionnaire_for_client_risk', $this->user);
            }

            $this->pass = true;
        }

        if ($this->form == 'source_of_income' || ($this->multiSteps == false && in_array('source_of_income', $this->forms))) {
            $this->source_of_fund_answers = array_filter($this->source_of_fund_answers);
            $postArr = array_map('array_filter', $this->source_of_fund_multi_answers);
            $this->source_of_fund_multi_answers = array_filter($postArr);
        }

        if ($this->form == 'employment_information' || !$this->multiSteps) {
            $userExtraDetails->job_title = $this->job_title;
            $userExtraDetails->professionalism_id = $this->professionalism;
            $userExtraDetails->business_sector_id = !empty($this->business_sector) ? $this->business_sector : null;
            $userExtraDetails->business_nature = $this->business_nature;
            $userExtraDetails->educational_major = !empty($this->educational_major) ? $this->educational_major : null;
            $userExtraDetails->province_id = !empty($this->province) ? $this->province : null;
            $userExtraDetails->business_country_id = !empty($this->business_country) ? $this->business_country : null;
            $userExtraDetails->business_city = !empty($this->business_city) ? $this->business_city : null;
            $userExtraDetails->institution_name = $this->business_facility_name;
            $userExtraDetails->business_address = !empty($this->business_address) ? $this->business_address : null;
            $userExtraDetails->business_province_id = !empty($this->business_province_id) ? $this->business_province_id : null;
            $userExtraDetails->employment_source_of_fund = $this->employment_source_of_fund;
            $userExtraDetails->trading_on_behalf = $this->trading_on_behalf;
            $userExtraDetails->save();

            $this->user_extra_id = $userExtraDetails->id;

            if ($userExtraDetails->professionalism_id) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('employment_information', $this->user);
            }
        }

        $user->save();

        // update user jscs extra attributes
        $userExtraDetails->user_title_id = $this->user_title_id;
        $userExtraDetails->job_title = $this->job_title;
        $userExtraDetails->professionalism_id = $this->professionalism;
        $userExtraDetails->business_sector_id = !empty($this->business_sector) ? $this->business_sector : null;
        $userExtraDetails->institution_name = $this->business_facility_name;
        $userExtraDetails->business_nature = $this->business_nature;
        $userExtraDetails->educational_major = !empty($this->educational_major) ? $this->educational_major : null;
        $userExtraDetails->province_id = !empty($this->province) ? $this->province : null;
        $userExtraDetails->business_country_id = !empty($this->business_country) ? $this->business_country : null;
        $userExtraDetails->business_city = !empty($this->business_city) ? $this->business_city : null;
        $userExtraDetails->business_address = !empty($this->business_address) ? $this->business_address : null;
        $userExtraDetails->business_province_id = !empty($this->business_province_id) ? $this->business_province_id : null;
        $userExtraDetails->employment_source_of_fund = $this->employment_source_of_fund;
        $userExtraDetails->trading_on_behalf = $this->trading_on_behalf;
        $userExtraDetails->politically_person = $this->politically_person;
        $userExtraDetails->contact_method = $this->contact_method;
        $userExtraDetails->real_beneficiary_name = $this->real_beneficiary_name;
        $userExtraDetails->political_position = $this->political_position;
        $userExtraDetails->citizenship_confirmed_at = $this->citizenship_confirmed_at ? now() : null;
        $userExtraDetails->save();

        $this->user_extra_id = $userExtraDetails->id;

        if ($this->form == 'source_of_income' || ($this->multiSteps == false && in_array('source_of_income', $this->forms))) {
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

            // for multi-answers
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

            if ($this->source_of_fund_questions && (count($this->source_of_fund_questions) <= $user->userSourceOfFundAnswers()->count())) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('source_of_income', $this->user);
            }
        }

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            $this->politically_person_answers = array_filter($this->politically_person_answers);
            $postArr = array_map('array_filter', $this->politically_person_multi_answers);
            $this->politically_person_multi_answers = array_filter($postArr);

            foreach ($this->politically_person_answers as $key => $value) {
                $answer = explode('-', $key);
                $to_insert = [
                    'kyc_questionnaire_id' => $answer[1],
                    $answer[0] => $value ?: null,
                ];
                $user->userPoliticallyPersonAnswers()->updateOrCreate([
                    'kyc_questionnaire_id' => $answer[1],
                ], $to_insert);
            }

            // for multi-answers
            foreach ($this->politically_person_multi_answers as $question_id => $answers) {
                $user->userPoliticallyPersonAnswers()->where('kyc_questionnaire_id', $question_id)->whereNotIn('kyc_questionnaire_answer_id', $answers)->delete();
                foreach ($answers as $answer) {
                    $to_insert = [
                        'kyc_questionnaire_id' => $question_id,
                        'kyc_questionnaire_answer_id' => $answer,
                    ];
                    $user->userPoliticallyPersonAnswers()->firstOrCreate($to_insert);
                }
            }

            if ($this->politically_person == '0') {
                $user->userPoliticallyPersonAnswers()->delete();
            }

            if (isset($userExtraDetails->politically_person, $userExtraDetails->citizenship_confirmed_at, $userExtraDetails->trading_on_behalf)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }
        }

        if ($this->form == 'documents' || !$this->multiSteps) {
            // other to fill the ID card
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

            // or to fill the driving license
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

            if ($this->other_document) {
                $path = $this->storeFile($this->other_document, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $user->id,
                    'type' => 'others',
                ], [
                    'path' => $path,
                ]);
                $this->user_identity_documents['others'] = $path;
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

            if (count($this->user_identity_documents) >= 2) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $user->id, $user);
            }
        }

        if ($this->form == 'contact_method' || !$this->multiSteps) {
            if (!empty($this->contact_method)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('contact_method', $this->user);
            }

            $userExtraDetails->contact_method = $this->contact_method;
            $userExtraDetails->save();
        }

        UserProfileInformationUpdated::dispatch($this->user->application);
    }

    public function updatedPoliticallyPerson()
    {
        if (isset($this->politically_person) && $this->politically_person == '0') {
            $this->show_political_position_name = false;
            $this->show_political_position_confirm = true;
        } else {
            $this->show_political_position_confirm = false;
            $this->show_political_position_name = true;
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

    public function updatedUserEligibilityAnswersRisk($value)
    {
        $answer = AsicAnswer::query()->where('id', $value)->first();

        if (!$answer) {
            return;
        }

        $questionId = $answer->asic_question_id;

        foreach ($this->shouldBeTextAnswersRisk as $key => $aId) {
            $prevAnswer = AsicAnswer::find($aId);
            if ($prevAnswer && $prevAnswer->asic_question_id == $questionId) {
                unset($this->shouldBeTextAnswersRisk[$key], $this->user_eligibility_text_answers_risk[$questionId]);
            }
        }

        if ($answer->is_text) {
            $this->shouldBeTextAnswersRisk[] = $answer->id;
        }

        $selectedQuestionRiskId = AsicAnswer::query()
            ->where('asic_question_id', $answer->asic_question_id)
            ->whereNotNull('select_question_id')
            ->value('select_question_id');

        if ($selectedQuestionRiskId) {
            $this->user_eligibility_answers_risk[$selectedQuestionRiskId] = null;
            $this->disabledQuestions[$selectedQuestionRiskId] = false;
        }

        if ($answer->is_selected) {
            $this->user_eligibility_answers_risk[$answer->select_question_id] = $answer->asic_answer;
            $this->disabledQuestions[$answer->select_question_id] = true;
        }
    }

    public function updatedUserEligibilityAnswers($value)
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

        $selectedQuestionId = AsicAnswer::query()
            ->where('asic_question_id', $answer->asic_question_id)
            ->whereNotNull('select_question_id')
            ->value('select_question_id');

        if ($selectedQuestionId) {
            $this->user_eligibility_answers[$selectedQuestionId] = null;
            $this->disabledQuestions[$selectedQuestionId] = false;
        }

        if ($answer->is_selected) {
            $this->user_eligibility_answers[$answer->select_question_id] = $answer->asic_answer;
            $this->disabledQuestions[$answer->select_question_id] = true;
        }
    }

    public function updatedUserEligibilityAnswersNew($value)
    {
        $answer = AsicAnswer::query()->where('id', $value)->first();

        if (!$answer) {
            return;
        }

        $selectedQuestionTmdId = AsicAnswer::query()
            ->where('asic_question_id', $answer->asic_question_id)
            ->whereNotNull('select_question_id')
            ->value('select_question_id');

        // reset the selected question
        if ($selectedQuestionTmdId) {
            $this->user_eligibility_answers_new[$selectedQuestionTmdId] = null;
            $this->disabledQuestions[$selectedQuestionTmdId] = false;
        }

        if ($answer->is_selected) {
            // select the answer for dependent question
            $this->user_eligibility_answers_new[$answer->select_question_id] = $answer->asic_answer;
            // disable the question
            $this->disabledQuestions[$answer->select_question_id] = true;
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

    public function updatedPoliticallyPersonMultiAnswers($value)
    {
        $this->politically_person_multi_answers = collect($this->politically_person_multi_answers)
            ->map(function ($item, $key) {
                return array_filter($item);
            })->toArray();
    }

    private function stepRules($form = null)
    {
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        // rules based steps
        $rules = [
            'profile_information' => [
                'user_title_id' => 'nullable|exists:user_titles,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'first_name' => 'required|string|regex:/^[\pL\s\-\']+$/u|max:191',
                'last_name' => 'required|string|regex:/^[\pL\s\-\']+$/u|max:191',
                'phone_number' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'post_code' => 'required|numeric',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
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
                'province' => 'nullable|exists:provinces,id,deleted_at,NULL|in:' . implode(',', (array) $this->provinces_ids) . '|' . Rule::requiredIf($this->multiSteps),
                'city' => 'required|string|max:191' ,
                'zip_code' => 'required|string|max:191' ,
                'address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
            ],
            'client_eligibility' => [
                'user_eligibility_answers.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'user_eligibility_text_answers.*' => 'nullable|string|max:191',
            ],
            'target_market_determination' => [
                'user_eligibility_answers_new.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'questionnaire_for_client_risk' => [
                'user_eligibility_answers_risk.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'user_eligibility_text_answers_risk.*' => 'nullable|string|max:191',
            ],
            'employment_information' => [
                'professionalism' => 'nullable|exists:professionalisms,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'source_of_income' => [
                'source_of_fund_answers.*' => 'nullable',
            ],
            'terms_and_conditions' => [
                'trading_on_behalf' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'real_beneficiary_name' => 'nullable|' . Rule::requiredIf($this->trading_on_behalf == '1'),
                'politically_person' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                'politically_person_answers.*' => 'nullable',
                'politically_exposed_confirm' => 'nullable',
                'political_position' => 'nullable|' . Rule::requiredIf($this->politically_person == '1'),
                'citizenship_confirmed_at' => [
                    Rule::when($this->multiSteps, [
                        'required',
                        'accepted',
                    ]),
                ],
            ],
            'documents' => [
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf($this->multiSteps && ($this->citizenship_id == $this->auCountryId) && (!$this->front_id && !array_key_exists('id_card_1', $this->user_identity_documents))),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf($this->multiSteps && ($this->citizenship_id == $this->auCountryId) && (!$this->back_id && !array_key_exists('id_card_2', $this->user_identity_documents))),
                'drivers_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'drivers_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf($this->multiSteps && ($this->citizenship_id != $this->auCountryId) && (!$this->passport && !array_key_exists('passport', $this->user_identity_documents))),
                'residence' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf($this->multiSteps &&
                    !$this->residence && !array_key_exists('utility_bill', $this->user_identity_documents)
                    && $this->user->userCitizenship?->country_code != 'TH'),
            ],
            'sumsub' => [
                'front_id' => 'nullable',
            ],
            'contact_method' => [
                'contact_method' => 'nullable|array|' . Rule::RequiredIf($this->multiSteps == '1'),
            ],
        ];

        if ($this->form == 'terms_and_conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['terms_and_conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }

        if ($this->form == 'employment_information' || !$this->multiSteps) {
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

        if (!empty($this->source_of_fund_questions) && $this->form == 'source_of_income' || (!$this->multiSteps && in_array('source_of_income', $this->forms))) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] = null;
                    if ($question['is_required']) {
                        $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] .= Rule::requiredIf($this->multiSteps) . '|';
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
                    $rules_text = $question['is_required'] && $this->multiSteps ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rules_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rules_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric|min:1';
                    }
                    $rules['source_of_income'][$variable_name] = $rules_text;
                }
            }
        }

        if ($this->politically_person && ($this->form == 'terms_and_conditions' || !$this->multiSteps)) {
            foreach ($this->politically_person_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['terms_and_conditions']['politically_person_multi_answers.' . $question['id']] = ($question['is_required'] ? 'required' : 'nullable') . '|exists:kyc_questionnaire_answers,id,deleted_at,NULL';
                } else {
                    $variable_name = 'politically_person_answers.' . ($question['has_answer'] ? 'kyc_questionnaire_answer_id-' : 'answer_text-') . $question['id'];
                    $rules_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rules_text .= '|exists:user_kyc_questionnaire_answers,id,deleted_at,NULL';
                    } else {
                        $rules_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric';
                    }
                    $rules['terms_and_conditions'][$variable_name] = $rules_text;
                }
            }
        }

        if ($this->form == 'client_eligibility' || !$this->multiSteps) {
            foreach ($this->user_eligibility as $id => $q) {
                $rules['client_eligibility']["user_eligibility_answers.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }

            foreach ($this->user_eligibility_answers as $questionId => $answerId) {
                $rules['client_eligibility']["user_eligibility_text_answers.$questionId"] = [
                    'string',
                    'max:191',
                    Rule::requiredIf(
                        in_array((int) $answerId, $this->shouldBeTextAnswers)
                    ),
                ];
            }
        }

        if ($this->form == 'target_market_determination' || !$this->multiSteps) {
            foreach ($this->user_eligibility_new as $id => $q) {
                $rules['target_market_determination']["user_eligibility_answers_new.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($this->form == 'questionnaire_for_client_risk' || !$this->multiSteps) {
            foreach ($this->user_eligibility_risk as $id => $q) {
                $rules['questionnaire_for_client_risk']["user_eligibility_answers_risk.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }

            foreach ($this->user_eligibility_answers_risk as $questionId => $answerId) {
                $rules['questionnaire_for_client_risk']["user_eligibility_text_answers_risk.$questionId"] = [
                    'string',
                    'max:191',
                    Rule::requiredIf(
                        in_array((int) $answerId, $this->shouldBeTextAnswersRisk)
                    ),
                ];
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];

            foreach ($rules as $rule) {
                foreach ($rule as $key => $value) {
                    $oneStepRules[$key] = $value;
                }
            }

            return $oneStepRules;
        }

        return $rules[$this->form];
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
