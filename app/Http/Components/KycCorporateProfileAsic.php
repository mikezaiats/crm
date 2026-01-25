<?php

namespace App\Http\Components;

use App\Jobs\UpdateMtAccountInfoJob;
use App\Libraries\ServicesApi\Sumsub\Sumsub;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\AppType;
use App\Models\AsicAnswer;
use App\Models\AsicQuestion;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\CompanyType;
use App\Models\Gender;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserEligibilityTrial;
use App\Models\UserExtra;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\AcceptedRegulationCountry;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\RedirectsImpersonationUser;
use App\Traits\WithCustomFileUploads;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;

/*
    Account type: Corporate && Agent (Individual, Corporate)
    Entities: Asic
*/
class KycCorporateProfileAsic extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use HandlesKycStepNavigation;

    public $shouldDisableEmailAndPhone;

    public $user;

    public $data;

    public $birthdate;

    public $company;

    public $app_strength;

    public $company_types = [];

    public $company_holders_owners = [];

    public $genders;

    public $user_documents;

    public $completed_profile;

    public $form;

    public $countries;

    public $nationalities;

    public $currentStep = 0;

    public $multiSteps;

    public $order_documents;

    public $forms;

    public $other_document;

    public $totalStep;

    public $is_user;

    public $today_trials;

    public $password = '';

    public $first_name;

    public $last_name;

    public $email;

    public $gender_id;

    public $country;

    public $citizenship;

    public $address;

    public $city;

    public $shareholding_percentage;

    public $front_id;

    public $back_id;

    public $utility_bills;

    public $phone_number;

    public $post_code;

    public $user_as_holder;

    public $affiliate_company;

    public $affiliate_website;

    public $affiliate_additional_info;

    // company variables
    public $company_name;

    public $company_type;

    public $company_type_id;

    public $company_no;

    public $company_type_other_id;

    public $company_lei;

    public $company_country;

    public $company_address;

    public $cfd_trading_knowledge;

    public $company_post_code;

    public $company_phone_number;

    // eligibility questions
    public $eligibility_question;

    public $user_trial;

    public $user_eligibility = [];

    public $user_eligibility_answers = [];

    public $passed_user_eligibility;

    public $pass = true;

    public $new_holder_name;

    public $new_holder_email;

    public $new_holder_post_code;

    public $new_holder_phone;

    public $new_holder_gender_id;

    public $new_holder_birthdate;

    public $new_holder_citizenship_id;

    public $new_holder_country_id;

    public $new_holder_address;

    public $new_holder_percentage_shareholding;

    public $new_holder_documents = [];

    public $new_holder_documents_container = [];

    public $is_edit_holder = false;

    public $holder;

    public $holder_id;

    public $edit_holder_name;

    public $edit_holder_email;

    public $edit_holder_post_code;

    public $edit_holder_phone;

    public $edit_holder_gender_id;

    public $edit_holder_birthdate;

    public $edit_holder_citizenship_id;

    public $edit_holder_country_id;

    public $edit_holder_address;

    public $edit_holder_percentage_shareholding;

    public $edit_holder_documents = [];

    public $apiUrl;

    public $externalUserId;

    public $accessToken;

    public $certificate_of_incorporation;

    public $company_operational_document;

    public $company_proof_address;

    public $company_authorization;

    public $upload_type;

    public $opened_modal = false;

    public $app_verification = 1;

    public $docs_uploaded = false;

    public $docs_saved = false;

    public $id_wise_enabled = false;

    public $trading_on_behalf;

    public $real_beneficiary_name;

    public $show_beneficiary_name = false;

    public $politically_person;

    public $political_position;

    public $show_political_position_name;

    public $show_political_position_confirm = false;

    public $politically_exposed_confirm;

    public $citizenship_confirmed_at;

    public $user_extra_id;

    public $proof_of_residence_type;

    public $show_kra = false;

    public $show_affidavit = false;

    public $kra_completed = false;

    public $affidavit_completed = false;

    public $kra;

    public $name_as_per_id;

    public $residence_address;

    public $apartment;

    public $street;

    public $town;

    public $extra_country;

    public $signature;

    public $date;

    public $address_confirm;

    public $errorMessage = false;

    public $passed_user_eligibility_new;

    public $target_market_determination_question;

    public $user_eligibility_answers_new = [];

    public $user_eligibility_text_answers = [];

    public $user_eligibility_new = [];

    public $passed_user_eligibility_risk;

    public $questionnaire_for_client_risk;

    public $user_eligibility_answers_risk = [];

    public $user_eligibility_text_answers_risk = [];

    public $user_eligibility_risk = [];

    public $shouldBeTextAnswersRisk = [];

    public $shouldBeTextAnswers = [];

    public $stepsStatus = [];

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
    }

    public function toggle()
    {
        $this->is_edit_holder = false;
        $this->new_holder_name = '';
        $this->new_holder_email = '';
        $this->new_holder_post_code = '';
        $this->new_holder_phone = '';
        $this->new_holder_gender_id = '';
        $this->new_holder_birthdate = '';
        $this->new_holder_citizenship_id = '';
        $this->new_holder_country_id = '';
        $this->new_holder_address = '';
        $this->new_holder_percentage_shareholding = '';
        $this->new_holder_documents_container = [];
        $this->new_holder_documents = [];

        $this->dispatch('openModal', data: 'holder');
    }

    public function deleteToggle($id)
    {
        $this->holder_id = $id;
        $this->dispatch('openDeleteModal');
    }

    public function addHolder()
    {
        $this->validate([
            'new_holder_name' => 'required|string|max:191',
            'new_holder_gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
            'new_holder_birthdate' => 'required|date|max:191',
            'new_holder_country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_address' => 'required|string|max:191',
            'new_holder_citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_post_code' => 'required|numeric',
            'new_holder_phone' => 'required|numeric|min:12',
            'new_holder_percentage_shareholding' => 'required|numeric',
            'new_holder_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_holders_owners,email,NULL,id,deleted_at,NULL',
            'new_holder_documents.id_card_1' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.id_card_2' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ]);

        $companyHolder = [
            'company_id' => $this->user->application->company()->first()->id,
            'name' => $this->new_holder_name,
            'email' => $this->new_holder_email,
            'phone' => $this->new_holder_post_code . '-' . $this->new_holder_phone,
            'gender_id' => $this->new_holder_gender_id,
            'birthdate' => $this->new_holder_birthdate,
            'citizenship_id' => $this->new_holder_citizenship_id,
            'country_id' => $this->new_holder_country_id,
            'address' => $this->new_holder_address,
            'percentage_shareholding' => $this->new_holder_percentage_shareholding,
        ];

        $user_holder = CompanyHoldersOwners::query()->create($companyHolder);

        // prepare documents to insert into database
        foreach ($this->new_holder_documents as $type => $uploaded_file) {
            $path = $this->storeFile($uploaded_file, 'storage/user-documents');
            $user_documents[] = [
                'type' => $type,
                'path' => $path,
            ];
        }

        // insert documnents
        $user_holder->userDocument()->createMany($user_documents);

        //update profile strength
        Application::updateApplicationStrength('company_holders', $this->user);

        $this->company_holders_owners[] = $user_holder;
        $this->dispatch('closeModal');
    }

    public function editHolder($id)
    {
        $this->holder = CompanyHoldersOwners::with('userDocument')->find($id);

        $this->is_edit_holder = true;

        if ($this->holder->user_id) {
            $this->currentStep = 0;
            $this->fetch($this->currentStep);
            $this->dispatch('scrollTo', data: 'personal_information');
        } else {
            $this->new_holder_name = $this->holder->name;
            $this->new_holder_email = $this->holder->email;
            $this->new_holder_post_code = explode('-', $this->holder->phone)[0];
            $this->new_holder_phone = explode('-', $this->holder->phone)[1];
            $this->new_holder_gender_id = $this->holder->gender_id;
            $this->new_holder_birthdate = $this->holder->birthdate;
            $this->new_holder_citizenship_id = $this->holder->citizenship_id;
            $this->new_holder_country_id = $this->holder->country_id;
            $this->new_holder_address = $this->holder->address;
            $this->new_holder_percentage_shareholding = $this->holder->percentage_shareholding;
            $this->new_holder_documents_container = $this->holder->userDocument->pluck('path', 'type')->toArray();
            $this->dispatch('openModal', data: 'holder');
        }
    }

    public function updateHolder()
    {
        $this->validate([
            'new_holder_name' => 'required|string|max:191',
            'new_holder_gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
            'new_holder_birthdate' => 'required|date|max:191',
            'new_holder_country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_address' => 'required|string|max:191',
            'new_holder_citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_post_code' => 'required|numeric',
            'new_holder_phone' => 'required|numeric|min:12',
            'new_holder_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_holders_owners,email,' . $this->holder->id . ',id,deleted_at,NULL',
            'new_holder_percentage_shareholding' => 'nullable|numeric',
            'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ]);

        $this->holder->name = $this->new_holder_name;
        $this->holder->email = $this->new_holder_email;
        $this->holder->phone = $this->new_holder_post_code . '-' . $this->new_holder_phone;
        $this->holder->gender_id = $this->new_holder_gender_id;
        $this->holder->birthdate = $this->new_holder_birthdate;
        $this->holder->citizenship_id = $this->new_holder_citizenship_id;
        $this->holder->country_id = $this->new_holder_country_id;
        $this->holder->address = $this->new_holder_address;
        $this->holder->percentage_shareholding = $this->new_holder_percentage_shareholding;
        $this->holder->save();

        foreach ($this->new_holder_documents as $type => $uploaded_file) {
            $path = $this->storeFile($uploaded_file, 'storage/user-documents');
            CompanyHoldersOwnersDocument::query()->where('type', $type)->where('company_holders_owners_id', $this->holder->id)
                ->update(['path' => $path]);
        }

        $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with('user', 'userDocument')->get();
        $this->dispatch('closeModal');
    }

    public function deleteHolder()
    {
        $companyHolder = CompanyHoldersOwners::query()->where('id', $this->holder_id)->where('company_id', $this->user->application->company->id)->first();
        $companyHolder->delete();

        $this->company_holders_owners = $this->company_holders_owners->filter(function ($value) {
            return $value->id != $this->holder_id;
        });
        $this->dispatch('closeDeleteModal');
    }

    public function validation($form)
    {
        $this->validate($this->stepRules($form));
    }

    public function fetch($step)
    {
        $this->form = str_replace('_', '-', $this->forms[$step]);

        $this->user->loadMissing([
            'userExtra',
            'companyHolder'
        ]);

        $userExtra = $this->user->userExtra;
        $this->user_extra_id = $userExtra ? $userExtra->id : null;

        if ($this->form == 'profile-information' || (!$this->multiSteps && in_array('profile_information', $this->forms))) {
            $user = $this->user;
            $this->first_name = $user->first_name;
            $this->last_name = $user->last_name;
            $this->email = $user->email;
            $this->gender_id = $user->gender_id;
            $this->birthdate = $user->birthdate;
            $this->country = $user->country_id;
            $this->citizenship = $user->citizenship_id;
            $this->address = $user->address;
            $this->city = $user->city;

            if ($user->phone) {
                $phone = explode('-', (string) $user->phone);
                $this->post_code = $phone[0] ?? '';
                $this->phone_number = $phone[1] ?? '';
            }

            $this->shareholding_percentage = $user->companyHolder->percentage_shareholding ?? '';
            $this->user_as_holder = $user->companyHolder ? true : false;

            $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;
            if ($this->user->can('access-corporate-account')) {
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with([
                    'user',
                    'userDocument',
                ])->get();
            }

            if ($this->user->can('access-affiliate-account')) {
                $this->affiliate_company = $user->userExtra->company ?? null;
                $this->affiliate_website = $user->userExtra->website ?? null;
                $this->affiliate_additional_info = $user->userExtra->additional_info ?? null;
            }
            $this->form = 'personal-information';
        }

        if ($this->form == 'upload-options' && $this->multiSteps) {
            $this->upload_type = null;
        }

        if ($this->form == 'documents' || (!$this->multiSteps && in_array('documents', $this->forms))) {
            if (!Application::isAppType('corporate', $this->user)) {
                if (!is_local_env() && site_config('sumsub', $this->user->application->affiliateWebsite?->name) == 'true') {
                    $sumsubService = new Sumsub();
                    // make an applicant request
                    $this->apiUrl = $sumsubService->uriService;
                    $this->externalUserId = $sumsubService->getExternalUserId();
                    $this->accessToken = $sumsubService->getAccessToken($this->externalUserId);
                }
            } else {
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with([
                    'user',
                    'userDocument',
                ])->get();
            }

            // handle proof_of_residence_type section
            if (array_key_exists('kra', $this->user_documents)) {
                $this->proof_of_residence_type = 'kra';
                $this->show_kra = true;
                $this->show_affidavit = false;
            } elseif (isset($userExtra->name_as_per_id) ||
                isset($userExtra->residence_address) ||
                isset($userExtra->apartment) ||
                isset($userExtra->street) ||
                isset($userExtra->town) ||
                isset($userExtra->extra_country) ||
                isset($userExtra->signature) ||
                isset($userExtra->date)) {
                $this->proof_of_residence_type = 'affidavit';
                $this->show_affidavit = true;
                $this->show_kra = false;
            }

            if ($userExtra) {
                $this->name_as_per_id = $userExtra->name_as_per_id;
                $this->residence_address = $userExtra->residence_address;
                $this->apartment = $userExtra->apartment;
                $this->street = $userExtra->street;
                $this->town = $userExtra->town;
                $this->extra_country = $userExtra->country;
                $this->signature = $userExtra->signature;
                $this->date = $userExtra->date;
                $this->address_confirm = isset($userExtra->address_confirm) && $userExtra->address_confirm == '1' ? true : false;
                $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at;
            }
        }

        if ($this->form == 'client-eligibility' || (!$this->multiSteps && in_array('client_eligibility', $this->forms))) {
            $this->passed_user_eligibility = $this->app_strength['strength_data']['client_eligibility'] ?? [];

            $questionsType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
            $trialType = UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST;

            $this->eligibility_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                    $query->where('type', $questionsType);
                })
                ->with(['asicQuestion' => function ($query) use ($questionsType) {
                    $query->where('type', $questionsType)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

            if ($this->eligibility_question->count() == 0) {
                $questionsType = AsicQuestion::KYC;
                $trialType = UserEligibilityTrial::KYC;
                $this->eligibility_question = $this->user->application->userEligibility()
                    ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                        $query->where('type', $questionsType);
                    })
                    ->with(['asicQuestion' => function ($query) use ($questionsType) {
                        $query->where('type', $questionsType)
                        ->with(['asicAnswer' => function ($subQuery) {
                            $subQuery->orderBy('sort_order');
                        }]);
                    }])
                    ->withAggregate('asicQuestion', 'sort_order')
                    ->orderBy('asic_question_sort_order')
                    ->get();
            }

            if ($this->eligibility_question->count() == 0) {
                $questionsType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD;
                $trialType = UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST;
                $this->eligibility_question = $this->user->application->userEligibility()
                    ->whereHas('asicQuestion', function ($query) use ($questionsType) {
                        $query->where('type', $questionsType);
                    })
                    ->with(['asicQuestion' => function ($query) use ($questionsType) {
                        $query->where('type', $questionsType)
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
                            ];
                    }
                }
            }
        }

        if ($this->form == 'target-market-determination' || ($this->multiSteps == false && in_array('target_market_determination', $this->forms))) {
            $this->passed_user_eligibility_new = $this->app_strength['strength_data']['target_market_determination'];

            $this->target_market_determination_question = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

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

        if ($this->form == 'questionnaire-for-client-risk' || ($this->multiSteps == false && in_array('questionnaire_for_client_risk', $this->forms))) {
            $this->passed_user_eligibility_risk = $this->app_strength['strength_data']['questionnaire_for_client_risk'];

            $this->questionnaire_for_client_risk = $this->user->application->userEligibility()
                ->whereHas('asicQuestion', function ($query) {
                    $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE);
                })
                ->with(['asicQuestion' => function ($query) {
                    $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE)
                    ->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }])
                ->withAggregate('asicQuestion', 'sort_order')
                ->orderBy('asic_question_sort_order')
                ->get();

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
                        // continue;
                    }

                    $this->user_eligibility_risk[$question->asic_question_id]['question'] = $translated_question->question;
                    $this->user_eligibility_risk[$question->asic_question_id]['note'] = $translated_question->note;
                    $this->user_eligibility_risk[$question->asic_question_id]['sort_order'] = $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0;

                    foreach ($translated_answers as $answer) {
                        $this->user_eligibility_risk[$question->asic_question_id]['answer'][$answer->id] =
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

        if ($this->form == 'company-profile' || (!$this->multiSteps && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $this->company_types = CompanyType::getCompanyTypes();
            $this->company_type_other_id = $this->company_types->where('key', 'other')->value('id');

            $this->company_name = $company_details->company_name;
            $this->company_type = $company_details->company_type;
            $this->company_type_id = $company_details->company_type_id;
            $this->company_no = $company_details->company_number;
            $this->company_lei = $company_details->lei_number;
            $this->company_country = $company_details->country_id;
            $this->company_address = $company_details->registered_address;

            if ($company_details->business_phone) {
                $phone = explode('-', $company_details->business_phone);
                $this->company_post_code = $phone[0] ?? '';
                $this->company_phone_number = $phone[1] ?? '';
            }
        }

        if ($this->form == 'company-holders' || (!$this->multiSteps && in_array('company_holders', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user')->get();
        }

        if ($userExtra && ($this->form == 'terms-and-conditions' || (!$this->multiSteps && in_array('terms_and_conditions', $this->forms)))) {
            $this->trading_on_behalf = $userExtra->trading_on_behalf;
            $this->show_beneficiary_name = $userExtra->trading_on_behalf ? true : false;
            $this->real_beneficiary_name = $userExtra->real_beneficiary_name;
            $this->show_political_position_name = $userExtra->politically_person == '1' ? true : false;
            $this->show_political_position_confirm = isset($userExtra->politically_person) && $userExtra->politically_person == '0' ? true : false;
            $this->politically_person = $userExtra->politically_person;
            $this->political_position = $userExtra->political_position;
            $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at;

            if ($userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
        }
    }

    public function submit()
    {
        $this->store();

        // check if user or admin upload all document
        $required_documents = [
            'id_card_1',
            'utility_bill',
        ];

        if (!$this->id_wise_enabled) {
            $required_documents[] = 'id_card_2';
        }

        if ($this->user->can('access-africa-regulation')) {
            if (($key = array_search('utility_bill', $required_documents)) !== false) {
                unset($required_documents[$key]);
            }

            if (!array_diff_key(array_flip($required_documents), $this->user_documents) && ($this->kra_completed || $this->affidavit_completed)) {
                Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
            }
        } else {
            // return true if all required documents is uploaded
            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
            }
        }

        $this->clearTemp();

        if (auth()->user()?->can('access-user-account')) {
            if (has_mobile_token()) {
                $this->dispatch('onboardingCompleted');

                session()->flash('info', trans('content.updated_successfully'));

                return;
            }

            return redirect(route('dashboard'));
        } else {
            session()->flash('success', trans('content.profile_info_updated_successfully'));

            return redirect()->route('manage-applications.show', [$this->user->application_id, 'application-information']);
        }
    }

    public function updatedProofOfResidenceType()
    {
        switch ($this->proof_of_residence_type) {
            case 'kra':
                $this->show_kra = true;
                $this->show_affidavit = false;
                $this->name_as_per_id = null;
                $this->residence_address = null;
                $this->apartment = null;
                $this->street = null;
                $this->town = null;
                $this->extra_country = null;
                $this->signature = null;
                $this->date = null;
                $this->address_confirm = false;

                break;

            case 'affidavit':
                $this->show_kra = false;
                $this->kra = null;
                $this->user->userDocument->where('type', 'kra')->first()?->delete();
                unset($this->user_documents['kra']);
                $this->show_affidavit = true;
                $this->kra = null;

                break;
        }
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
            if ($this->form == 'client-eligibility' && !$this->pass) {
                return;
            }

            if ($this->form == 'target-market-determination' && !$this->pass) {
                return;
            }

            if ($this->form == 'questionnaire-for-client-risk' && !$this->pass) {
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

    public function goToStep(int $step): void
    {
        $this->redirectIfNotAllowed();

        $maxStep = $this->getMaxStepIndex();

        if ($step < 0 || $step > $maxStep) {
            return;
        }

        // Don't navigate if clicking on current step
        if ($step === $this->currentStep) {
            return;
        }

        // Only save when moving forward
        if ($step > $this->currentStep) {
            $this->store();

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
        }

        $currentStepStatus = $this->stepsStatus[$this->currentStep] ?? null;

        $nextStepStatus = collect($this->stepsStatus)
            ->slice($this->currentStep + 1)
            ->firstWhere('completed', false);

        if ($currentStepStatus && $nextStepStatus && $currentStepStatus['completed'] && $nextStepStatus['completed'] === false) {
            $step = array_search($nextStepStatus, $this->stepsStatus);
        }

        $this->clearTemp();

        if (!empty($documentKeys = $this->getAllFilesInputs())) {
            $this->reset($documentKeys);
        }

        $this->currentStep = $step;
        $this->form = $this->forms[$this->currentStep] ?? $this->form;
        $this->fetchStepData($this->currentStep);
    }

    public function store()
    {
        $this->validation($this->form);

        if ($this->form == 'personal-information' || ($this->multiSteps == false && in_array('profile_information', $this->forms))) {
            // store personal information
            $user = $this->user;
            $user->first_name = $this->first_name;
            $user->last_name = $this->last_name;
            $user->email = $this->email;
            $user->gender_id = $this->gender_id;
            $user->birthdate = $this->birthdate;
            $user->phone = implode('-', [$this->post_code, $this->phone_number]);
            $user->country_id = $this->country;
            $user->citizenship_id = $this->citizenship;
            $user->address = $this->address;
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

            if (Application::isAppType('corporate', $this->user)) {
                if ($this->user_as_holder) {
                    CompanyHoldersOwners::updateOrCreate(['user_id' => $user->id], [
                        'percentage_shareholding' => $this->shareholding_percentage,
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

        if (($this->multiSteps == false && in_array('documents', $this->forms)) || (in_array($this->form, ['documents', 'personal-information', 'documents-residence-indv']))) {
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

            if ($this->other_document) {
                $path = $this->storeFile($this->other_document, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $this->user->id,
                    'type' => 'others',
                ], [
                    'path' => $path,
                ]);
                $this->user_documents['others'] = $path;
            }

            if ($this->company_operational_document) {
                $path = $this->storeFile($this->company_operational_document, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'company_operational_document',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['company_operational_document'] = $path;
            }

            if ($this->company_proof_address) {
                $path = $this->storeFile($this->company_proof_address, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'company_proof_address',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['company_proof_address'] = $path;
            }

            if ($this->company_authorization) {
                $path = $this->storeFile($this->company_authorization, 'storage/user-documents');
                UserDocument::query()->updateOrCreate(
                    [
                        'user_id' => $this->user->id,
                        'type' => 'company_authorization',
                    ],
                    [
                        'path' => $path,
                    ]
                );
                $this->user_documents['company_authorization'] = $path;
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

            if ($this->kra) {
                $path = $this->storeFile($this->kra, 'storage/user-documents');
                UserDocument::query()->updateOrCreate([
                    'user_id' => $this->user->id,
                    'type' => 'kra',
                ], [
                    'path' => $path,
                ]);
                $this->user_documents['kra'] = $path;
            }
            $userExtra = UserExtra::firstOrNew(['user_id' => $this->user->id]);

            if (($this->id_wise_enabled && $this->form == 'documents') || (!$this->id_wise_enabled && $this->form == 'documents-residence-indv') || !$this->multiSteps) {
                $userExtra->name_as_per_id = $this->name_as_per_id;
                $userExtra->residence_address = $this->residence_address;
                $userExtra->apartment = $this->apartment;
                $userExtra->street = $this->street;
                $userExtra->town = $this->town;
                $userExtra->country = $this->extra_country;
                $userExtra->signature = $this->signature;
                $userExtra->date = $this->date;
                $userExtra->address_confirm = isset($this->address_confirm) && $this->address_confirm ? '1' : null;
                $userExtra->expiry_date = empty($this->expiry_date) ? null : $this->expiry_date;
                $userExtra->save();
            }

            // check kra or affidavit strength
            if (array_key_exists('kra', $this->user_documents)) {
                $this->kra_completed = true;
            } elseif (
                ($userExtra->name_as_per_id || $this->name_as_per_id) &&
                ($userExtra->residence_address || $this->residence_address) &&
                ($userExtra->apartment || $this->apartment) &&
                ($userExtra->town || $this->town) &&
                ($userExtra->street || $this->street) &&
                ($userExtra->country || $this->extra_country) &&
                ($userExtra->date || $this->date) &&
                ($userExtra->address_confirm || $this->address_confirm) &&
                ($userExtra->signature || $this->signature)) {
                $this->affidavit_completed = true;
            }
        }

        if ($this->form == 'client-eligibility' || ($this->multiSteps == false && in_array('client_eligibility', $this->forms))) {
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

                    $random_questions = AsicQuestion::query()->where('type', AsicQuestion::KYC)->inRandomOrder()->take(5)->pluck('id')->toArray();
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
                                ];
                            }
                        }
                    }

                    $hasDataKyc = $this->user->application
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
                            $question->save();
                        }
                    }

                    //The user answered all questions correctly on the first attempt
                    if ($this->user_trial) {
                        $this->user_trial->count = UserEligibilityTrial::FIRST_ATTEMPT;
                        $this->user_trial->save();
                    }

                    $hasDataKyc = $this->user->application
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

            if ($eligibility->asicQuestion->type == AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD) {
                $required_correct_answers = 6;
                $correct_answers_count = 0;
                foreach ($this->user_eligibility_answers as $question_id => $answer_id) {
                    if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                        $correct_answers_count++;
                    }
                }

                if ($this->user_eligibility_answers && $correct_answers_count < $required_correct_answers) {
                    if ($this->user_trial) {
                        $this->user_trial?->increment('count');
                    }

                    $random_questions = AsicQuestion::query()
                            ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD)
                            ->inRandomOrder()
                            ->take(8)
                            ->pluck('id')
                            ->toArray();

                    $i = 0;
                    foreach ($this->eligibility_question as &$eligibility) {
                        $eligibility->asic_answer_id = null;
                        $eligibility->asic_question_id = $random_questions[$i++];
                        $eligibility->save();
                    }

                    // reject only if user failed to answer
                    if ($this->is_user && $this->user_trial?->count >= 3) {
                        $this->user->application->approved = '-1';
                        $this->user->application->completed = '0';
                        $this->user->application->save();

                        $comment = trans('content.reason_client_failed_eligibility');

                        $this->createOrder($comment);

                        $this->pass = false;
                        $this->errorMessage = true;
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
                                ];
                            }
                        }
                    }

                    $hasDataTestOld = $this->user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataTestOld) {
                        Application::updateApplicationStrength('client_eligibility', $this->user, '0');
                    }

                    Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

                    $this->pass = false;
                } else {
                    foreach ($this->eligibility_question as &$question) {
                        if (isset($this->user_eligibility_answers[$question->asic_question_id])) {
                            $question->asic_answer_id = $this->user_eligibility_answers[$question->asic_question_id];
                            $question->save();
                        }
                    }

                    $hasDataTestOld = $this->user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataTestOld) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('client_eligibility', $this->user);
                    }

                    $this->pass = true;
                }
            }

            if ($eligibility->asicQuestion->type == AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST) {
                $required_correct_answers = 6;
                $correct_answers_count = 0;
                foreach ($this->user_eligibility_answers as $question_id => $answer_id) {
                    if (data_get($questions_answers, $question_id . '.' . $answer_id) == 1) {
                        $correct_answers_count++;
                    }
                }

                if ($this->user_eligibility_answers && $correct_answers_count < $required_correct_answers) {
                    if ($this->user_trial) {
                        $this->user_trial?->increment('count');
                    }

                    $random_questions = AsicQuestion::query()
                            ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST)
                            ->inRandomOrder()
                            ->take(8)
                            ->pluck('id')
                            ->toArray();

                    $i = 0;
                    foreach ($this->eligibility_question as &$eligibility) {
                        $eligibility->asic_answer_id = null;
                        $eligibility->asic_question_id = $random_questions[$i++];
                        $eligibility->save();
                    }

                    // reject only if user failed to answer
                    if ($this->is_user && $this->user_trial?->count >= 3) {
                        $this->user->application->approved = '-1';
                        $this->user->application->completed = '0';
                        $this->user->application->save();

                        $comment = trans('content.reason_client_failed_eligibility');
                        $this->createOrder($comment);

                        $this->pass = false;
                        $this->errorMessage = true;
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
                                ];
                            }
                        }
                    }

                    $hasDataTest = $this->user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataTest) {
                        Application::updateApplicationStrength('client_eligibility', $this->user, '0');
                    }

                    Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

                    $this->pass = false;
                } else {
                    foreach ($this->eligibility_question as &$question) {
                        if (isset($this->user_eligibility_answers[$question->asic_question_id])) {
                            $question->asic_answer_id = $this->user_eligibility_answers[$question->asic_question_id];
                            $question->save();
                        }
                    }

                    $hasDataTest = $this->user->application
                        ->userEligibility()
                        ->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST);
                        })
                        ->where(function ($q) {
                            $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                        })
                        ->exists();

                    if ($hasDataTest) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('client_eligibility', $this->user);
                    }

                    $this->pass = true;
                }
            }
        }

        if ($this->form == 'target-market-determination' || ($this->multiSteps == false && in_array('target_market_determination', $this->forms))) {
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

            if ($correct_answers_count != count($this->target_market_determination_question)) {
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
                return 'falied';

                return redirect()->back()->with('error', __('messages.based_on_your_selection'));
            } else {
                foreach ($this->target_market_determination_question as &$question) {
                    if (isset($this->user_eligibility_answers_new[$question->asic_question_id])) {
                        $question->asic_answer_id = $this->user_eligibility_answers_new[$question->asic_question_id];
                        $question->save();
                    }
                }

                $hasDataTmd = $this->user->application
                    ->userEligibility()
                    ->whereHas('asicQuestion', function ($q) {
                        $q->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE);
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

        if ($this->form == 'questionnaire-for-client-risk' || ($this->multiSteps == false && in_array('questionnaire_for_client_risk', $this->forms))) {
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

            $hasDataRisk = $this->user->application
                ->userEligibility()
                ->whereHas('asicQuestion', function ($q) {
                    $q->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE);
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

        if ($this->form == 'company-profile' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $company_details->company_name = $this->company_name;
            $company_details->company_type = $this->company_type;
            $company_details->company_type_id = $this->company_type_id;
            $company_details->company_number = $this->company_no;
            $company_details->lei_number = $this->company_lei;
            $company_details->country_id = $this->company_country;
            $company_details->registered_address = $this->company_address;
            $company_details->business_phone = implode('-', [$this->company_post_code, $this->company_phone_number]);
            $company_details->save();

            if (isset(
                $company_details->company_name,
                $company_details->company_name,
                $company_details->company_number,
                $company_details->country_id,
                $company_details->business_phone,
                $company_details->registered_address
            )) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_profile', $this->user);
            } else {
                Application::updateApplicationStrength('company_profile', $this->user, '0');
            }
        }

        if ($this->form == 'company-holders' || ($this->multiSteps == false && in_array('company_holders', $this->forms))) {
            if (!$this->user->can('access-corporate-account')) {
                abort(403);
            }

            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user')->get();

            if ($this->company_holders_owners->count() > 0) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_holders', $this->user);
            } else {
                Application::updateApplicationStrength('company_holders', $this->user, '0');
            }
        }

        if ($this->form == 'terms-and-conditions' || (!$this->multiSteps)) {
            // update user jscs extra attributes
            $userExtra = UserExtra::firstOrNew(['user_id' => $this->user->id]);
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

            if (in_array($this->user->application?->appType->name, Role::$agent_roles)) {
                if (array_key_exists('terms_and_conditions', $this->app_strength['strength_data'])) {
                    if (isset($userExtra->trading_on_behalf, $userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('terms_and_conditions', $this->user);
                    } else {
                        Application::updateApplicationStrength('terms_and_conditions', $this->user, '0');
                    }
                }
            } else {
                if (in_array('terms_and_conditions', $this->app_strength)) {
                    if (isset($userExtra->trading_on_behalf, $userExtra->politically_person, $userExtra->citizenship_confirmed_at)) {
                        $this->markStepCompleted();
                        Application::updateApplicationStrength('terms_and_conditions', $this->user);
                    } else {
                        Application::updateApplicationStrength('terms_and_conditions', $this->user, '0');
                    }
                }
            }
        }
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->user = $user;

        $this->id_wise_enabled = current_affiliate_config_key('id_wise', $this->user->application?->affiliateWebsite?->iso ?? null);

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

        $this->cfd_trading_knowledge = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => [
                'key' => [
                    'cfd-trading-knowledge-corporate',
                ],
            ],
            'where_json_contains' => [
                'countries' => [
                    'all', $user->country_id
                ]
            ],
        ]), session('locale'))->pluck('file', 'name')->first();

        $this->forms = array_filter(array_keys(array_reverse($this->app_strength['strength_data'] ?? [])), function ($value) {
            return $value != 'ib_offer';
        });

        // push the documents to the last step
        if (in_array('documents', $this->forms)) {
            unset($this->forms[array_search('documents', $this->forms)]);
            rsort($this->forms);
            $this->forms[] = 'documents';
        }

        //push target_market_determination after client_eligibility
        if (in_array('target_market_determination', $this->forms)) {
            if ($index = array_search('documents', $this->forms)) {
                unset($this->forms[array_search('target_market_determination', $this->forms)]);
                array_splice($this->forms, $index - 1, 0, 'target_market_determination');
            }
        }

        //push questionnaire_for_client_risk after client_eligibility
        if (in_array('questionnaire_for_client_risk', $this->forms)) {
            if ($index = array_search('documents', $this->forms)) {
                unset($this->forms[array_search('questionnaire_for_client_risk', $this->forms)]);
                array_splice($this->forms, $index - 1, 0, 'questionnaire_for_client_risk');
            }
        }

        if (current_affiliate_config_key('id_wise', $this->user->application?->affiliateWebsite?->iso)
            && array_key_exists('documents-residence-indv', $this->forms)
        ) {
            unset($this->forms[array_search('documents-residence-indv', $this->forms)]);
        }

        // push term and conditions to the last step
        if (in_array('terms_and_conditions', $this->forms)) {
            unset($this->forms[array_search('terms_and_conditions', $this->forms)], $this->forms[array_search('documents-residence-indv', $this->forms)]);

            rsort($this->forms);

            $this->forms[] = 'documents-residence-indv';
            $this->forms[] = 'terms_and_conditions';
        }

        $this->user->loadMissing(['userCitizenship']);

        if ($this->user->userCitizenship) {
            $this->updatedCitizinship($this->user->userCitizenship->id);
        }

        if ($this->id_wise_enabled && $multiSteps) {
            if ($user->application?->appType->name == 'agent') {
                $this->forms = array_merge(array_slice($this->forms, 0, array_search('documents', $this->forms)), ['upload-options'], array_slice($this->forms, array_search('documents', $this->forms)));
                unset(
                    $this->forms[array_search('terms_and_conditions', $this->forms)],
                    $this->forms[array_search('documents-residence-indv', $this->forms)],
                    $this->forms[array_search('documents', $this->forms)]
                );
                sort($this->forms);
                $this->forms[] = 'documents';
                $this->forms[] = 'terms_and_conditions';
            } else {
                $this->forms = array_merge(array_slice($this->forms, 0, array_search('documents', $this->forms)), ['upload-options'], array_slice($this->forms, array_search('documents', $this->forms)));
            }
        }

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_documents) > 0) {
            $this->docs_saved = true;
        }

        $this->order_documents = [];
        if ($this->user->application?->affiliateWebsite?->id == 1) {
            $this->order_documents = UserDocument::query()
                ->where('user_id', $this->user->id)
                ->whereHas('documentType', function ($query) {
                    $query->whereIn('key', [...UserDocument::$wholesale_documents, ...UserDocument::$sophisticated_documents]);
                })
                ->with('documentType')
                ->get();
        }

        $this->totalStep = count($this->forms) - 1;

        $missing = $this->getMissingStrengthForms();

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $this->id_wise_enabled
        );

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength
        );

        $this->fetch($this->currentStep);
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-corporate-profile-asic');
    }

    public function updatedCitizinship($id)
    {
        if (in_array($this->user->application->appType->name, AppType::$corporateAppTypes)) {
            return;
        }

        if (array_search('terms_and_conditions', $this->forms)) {
            unset($this->forms[array_search('terms_and_conditions', $this->forms)]);
        }
        rsort($this->forms);

        if (!in_array('documents-residence-indv', $this->forms)) {
            $this->forms[] = 'documents-residence-indv';
            $this->totalStep++;
        } else {
            unset($this->forms[array_search('documents-residence-indv', $this->forms)]);
            rsort($this->forms);
            $this->forms[] = 'documents-residence-indv';
        }
        $this->forms[] = 'terms_and_conditions';

        $this->totalStep = count($this->forms) - 1;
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

    public function updatedTradingOnBehalf()
    {
        if ($this->trading_on_behalf == '1') {
            $this->show_beneficiary_name = true;
        } else {
            $this->show_beneficiary_name = false;
            $this->real_beneficiary_name = null;
        }
    }

    public function updatedPoliticallyPerson()
    {
        if (isset($this->politically_person) && $this->politically_person == '0') {
            $this->show_political_position_name = false;
            $this->show_political_position_confirm = true;
            $this->political_position = null;
        } else {
            $this->show_political_position_name = true;
            $this->show_political_position_confirm = false;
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
    }

    private function stepRules($form)
    {
        $user_as_holder = $this->user_as_holder ? true : false;
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'personal-information' => [
                // user Profile
                'first_name' => 'required|string|alpha_spaces|max:50',
                'last_name' => 'required|string|alpha_spaces|max:50',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'post_code' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{1,5}$/',
                ],
                'phone_number' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                // user Address
                'country' => [
                    'required',
                    'numeric',
                    'exists:countries,id,deleted_at,NULL',
                    new AcceptedRegulationCountry(application: $this->user->application),
                ],
                'citizenship' => [
                    'nullable',
                    'numeric',
                    'exists:countries,id,deleted_at,NULL',
                    new AcceptedRegulationCountry(application: $this->user->application),
                    Rule::requiredIf($this->multiSteps)
                ],
                'city' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'birthdate' => [
                    'nullable',
                    'date',
                    'date_format:Y-m-d',
                    'before:-18 years',
                    Rule::requiredIf($this->multiSteps),
                ],
                //holder details
                'user_as_holder' => 'nullable',
                'affiliate_company' => 'nullable|string|max:191',
                'affiliate_website' => 'nullable|url|max:191',
                'affiliate_additional_info' => 'nullable|string|max:191',
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'shareholding_percentage' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!$this->id_wise_enabled && $this->is_user && (!array_key_exists('id_card_1', $this->user_documents) && $this->user->can('access-corporate-account'))),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user
                        && !$this->id_wise_enabled
                        && !array_key_exists('id_card_2', $this->user_documents)
                        && $this->user->can('access-corporate-account')
                        && $this->user->userCitizenship?->country_code != 'TH'),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user
                        && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->can('access-corporate-account')
                        && $this->user->userCitizenship?->country_code != 'TH'),
            ],
            'upload-options' => [
                'upload_type' => $this->id_wise_enabled && $this->multiSteps && !array_key_exists('id_card_1', $this->user_documents) && !array_key_exists('id_card_2', $this->user_documents) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'documents' => [
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!$this->id_wise_enabled && $this->is_user && !array_key_exists('id_card_1', $this->user_documents) && !$this->user->can('access-corporate-account')),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user
                        && !$this->id_wise_enabled
                        && !array_key_exists('id_card_2', $this->user_documents)
                        && !$this->user->can('access-corporate-account')
                        && $this->user->userCitizenship?->country_code != 'TH'),
                'certificate_of_incorporation' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('certificate_of_incorporation', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_operational_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_operational_document', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_proof_address' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_proof_address', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_authorization' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_authorization', $this->user_documents) && $this->user->can('access-corporate-account') && count($this->company_holders_owners) > 1),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->id_wise_enabled && $this->is_user
                        && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->userCitizenship?->country_code != 'TH'),
            ],
            'documents-residence-indv' => [],
            'client-eligibility' => [
                'user_eligibility_answers.*' => 'required|numeric|exists:asic_answers,id,deleted_at,NULL',
            ],
            'target-market-determination' => [
                'user_eligibility_answers_new.*' => 'required|numeric|exists:asic_answers,id,deleted_at,NULL',
            ],
            'questionnaire-for-client-risk' => [
                'user_eligibility_answers_risk.*' => 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
            ],
            'user-eligibility-text-answers-risk' => [
                'user_eligibility_text_answers_risk.*' => 'nullable|string|max:191',
            ],
            'company-profile' => [
                'company_name' => 'required|string',
                'company_type_id' => 'required|numeric|exists:company_types,id,deleted_at,NULL',
                'company_type' => 'nullable|string|max:191|required_if:company_type_id,' . $this->company_type_other_id,
                'company_no' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'company_country' => 'nullable|numeric|exists:countries,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'company_address' => [
                    'nullable',
                    'string',
                    'max:191',
                    Rule::requiredIf($this->multiSteps),
                ],
                'company_post_code' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_phone_number' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_lei' => 'nullable|alpha_num|size:20|' . Rule::requiredIf(function () {
                    return $this->user->can('access-asic-regulation') && $this->multiSteps;
                }),
            ],
            'company-holders' => [
                'company_holders_owners' => ['array', $this->user_as_holder || !$this->multiSteps ? 'min:0' : 'min:1'],
            ],
            'terms-and-conditions' => [
                'citizenship_confirmed_at' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                'politically_person' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'trading_on_behalf' => 'nullable|in:0,1|' . Rule::requiredIf($this->multiSteps),
                'real_beneficiary_name' => 'nullable|' . Rule::requiredIf($this->trading_on_behalf == '1'),
                'political_position' => 'nullable|' . Rule::requiredIf($this->politically_person == '1'),
                'politically_exposed_confirm' => 'nullable',
            ],
        ];

        if ($this->user->can('access-africa-regulation')) {
            if ($this->id_wise_enabled) {
                $rules['documents'] = [
                    'proof_of_residence_type' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                    'kra' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'kra' && !array_key_exists('kra', $this->user_documents)),
                    'name_as_per_id' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'residence_address' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'apartment' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'street' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'town' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'extra_country' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'signature' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'date' => 'nullable|date|date_format:Y-m-d|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'address_confirm' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                ];
            } else {
                $rules['documents-residence-indv'] = [
                    'proof_of_residence_type' => 'nullable|' . Rule::requiredIf($this->multiSteps),
                    'kra' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'kra' && !array_key_exists('kra', $this->user_documents)),
                    'name_as_per_id' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'residence_address' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'apartment' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'street' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'town' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'extra_country' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'signature' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'date' => 'nullable|date|date_format:Y-m-d|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                    'address_confirm' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->proof_of_residence_type == 'affidavit'),
                ];
            }

            if ($this->proof_of_residence_type == 'affidavit' && $this->multiSteps) {
                $rules['documents-residence-indv']['address_confirm'] = 'in:1';
            }
        } else {
            $rules['documents-residence-indv'] = [
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled && $this->is_user
                        && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->userCitizenship?->country_code != 'TH'),
            ];
        }

        if ($form == 'client-eligibility' || !$this->multiSteps) {
            foreach ($this->user_eligibility as $id => $q) {
                $rules['client-eligibility']["user_eligibility_answers.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($form == 'target-market-determination' || !$this->multiSteps) {
            foreach ($this->user_eligibility_new as $id => $q) {
                $rules['target-market-determination']["user_eligibility_answers_new.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($this->form == 'questionnaire-for-client-risk' || !$this->multiSteps) {
            foreach ($this->user_eligibility_risk as $id => $q) {
                $rules['questionnaire-for-client-risk']["user_eligibility_answers_risk.$id"] = 'nullable|numeric|exists:asic_answers,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps);
            }
        }

        if ($form == 'terms-and-conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['terms-and-conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }
        if (!$this->multiSteps) {
            $oneStepRules = [];
            foreach ($rules as $form => $value) {
                if (in_array(str_replace('-', '_', $form), $this->forms) || $form == 'personal-information') {
                    foreach ($value as $k => $r) {
                        $oneStepRules[$k] = $r;
                    }
                }
            }

            return $oneStepRules;
        } else {
            return $rules[$form];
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
