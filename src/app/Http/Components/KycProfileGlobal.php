<?php

namespace App\Http\Components;

use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Models\UserExtra;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Models\CompanyType;
use App\Models\UserDocument;
use App\Rules\StrongPassword;
use App\Rules\WithoutNumbers;
use App\Rules\UnsignedInteger;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNofityCS;
use App\Models\CompanyHoldersOwners;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Rules\EnglishAlphaNumberDash;
use App\Traits\WithCustomFileUploads;
use App\Models\UserSourceOfFundAnswer;
use App\Rules\AcceptedRegulationCountry;
use App\Traits\RedirectsImpersonationUser;
use App\Libraries\ServicesApi\Sumsub\Sumsub;
use App\Models\CompanyHoldersOwnersDocument;

/*
Account type: Individual
Entities: Global
*/
class KycProfileGlobal extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;

    public $user;

    public $data;

    public $company;

    public $company_types;

    public $birthdate;

    public $app_strength;

    public $company_holders_owners;

    public $genders;

    public $user_documents;

    public $completed_profile;

    public $tab;

    public $countries;

    public $nationalities;

    public $currentStep = 0;

    public $multiSteps;

    public $tabs;

    public $totalStep;

    public $is_user;

    public $today_trials;

    // user variables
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

    public $other_document;

    public $optional_utility_bills;

    public $phone_number;

    public $post_code;

    public $user_as_holder;

    public $affiliate_company;

    public $affiliate_website;

    public $affiliate_additional_info;

    public $company_name;

    public $company_type;

    public $company_type_id;

    public $id_card_number;

    public $place_of_issue;

    public $user_extra_id;

    public $company_no;

    public $company_type_other_id;

    public $company_lei;

    public $company_country;

    public $source_of_answers;

    public $company_address;

    public $company_post_code;

    public $company_phone_number;

    // holder variables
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

    // documents
    public $apiUrl;

    public $externalUserId;

    public $accessToken;

    public $certificate_of_incorporation;

    public $company_operational_document;

    public $company_proof_address;

    public $company_authorization;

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

    public $ignored_proof_residence_ctes;

    public $show_residence = true;

    public $docs_uploaded = false;

    public $docs_saved = false;

    public $id_wise_enabled = false;

    public $first_name_en;

    public $second_name_en;

    public $third_name_en;

    public $last_name_en;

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

        $this->dispatch('openModal');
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

        // insert documents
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
            $this->getData($this->currentStep);
            $this->dispatch('scroolTo', 'personal_information');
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
            $this->dispatch('openModal');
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
            CompanyHoldersOwnersDocument::query()
                ->where('type', $type)->where('company_holders_owners_id', $this->holder->id)
                ->update(['path' => $path]);
        }

        $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with('userDocument')->get();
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

    public function validation($tab)
    {
        $this->validate($this->stepRules($tab));
    }

    public function getData($step)
    {
        $this->tab = str_replace('_', '-', $this->tabs[$step]);

        $user = $this->user;
        $user->loadMissing([
            'userExtra', 'companyHolder', 'application'
        ]);

        $this->affiliate_website_id = $this->user->application->affiliate_website_id;

        if ($this->tab == 'seych-personal-information' || ($this->multiSteps == false && in_array('seych-personal-information', $this->tabs))) {
            $this->first_name = $user->isAnonymous() ? null : $user->first_name;
            $this->last_name = $user->last_name;
            $this->email = $user->email;
            $this->gender_id = $user->gender_id;
            $this->birthdate = $user->birthdate;
            $this->country = $user->country_id;
            $this->citizenship = $user->citizenship_id;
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

            $this->shareholding_percentage = $user->companyHolder->percentage_shareholding ?? '';
            $this->user_as_holder = $user->companyHolder ? true : false;

            try {
                $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;
            } catch (Exception $e) {
                // if the profile strength get error, re-prepare it
                $profile_strength = Application::prepareProfileStrength($this->user->application->appType->name, $this->user);

                $this->user->application->profile_strength = json_encode($profile_strength);
                $this->user->application->save();

                $this->completed_profile = $profile_strength['profile_information'][$this->user->id] == 1 ?? false;
            }

            if ($this->user->can('access-corporate-account')) {
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with('userDocument')->get();
            }

            if ($this->user->can('access-affiliate-account')) {
                $this->affiliate_company = $user->userExtra->company ?? null;
                $this->affiliate_website = $user->userExtra->website ?? null;
                $this->affiliate_additional_info = $user->userExtra->additional_info ?? null;
            }

            $this->tab = 'seych-personal-information';
        }

        if ($this->tab == 'seych-source-of-income' || !$this->multiSteps) {
            $source_of_fund = SourceOfFundQuestion::getTranslatedContent(SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(), session('locale'));
            foreach ($source_of_fund as $question) {
                $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
                $questionExists = collect($this->source_of_fund_questions)->firstWhere('id', $question->id);
                if (!$questionExists) {
                    $this->source_of_fund_questions[] = $question->toArray();
                }
            }

            $user_answers = UserSourceOfFundAnswer::with(['sourceOfFundQuestion'])->where('user_id', $this->user->id)->get()->groupBy('source_of_fund_question_id');
            if ($user_answers) {
                foreach ($user_answers as $question_id => $answers) {
                    if (count($answers) == 1 && $answers[0]->sourceOfFundQuestion?->type != 'checkbox') {
                        $key = ($answers[0]['answer_text'] ? 'answer_text' : 'source_of_fund_answer_id');
                        $this->source_of_fund_answers[$key . '-' . $question_id] = $answers[0][$key];
                    } else {
                        foreach ($answers as $answer) {
                            $this->source_of_fund_multi_answers[$question_id][$answer['source_of_fund_answer_id']] = $answer['source_of_fund_answer_id'];
                        }
                    }
                }
            }
        }

        if ($this->tab == 'seych-documents' || ($this->multiSteps == false && in_array('seych-documents', $this->tabs))) {
            if (!Application::isAppType('corporate', $this->user)) {
                if (!is_local_env() && site_config('sumsub', $this->user->application->affiliateWebsite?->name) == 'true') {
                    $sumsubService = new Sumsub();
                    // make an applicant request
                    $this->apiUrl = $sumsubService->uriService;
                    $this->externalUserId = $sumsubService->getExternalUserId();
                    $this->accessToken = $sumsubService->getAccessToken($this->externalUserId);
                }
            } else {
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with('userDocument')->get();
            }
        }

        if ($this->tab == 'company-profile' || ($this->multiSteps == false && in_array('company_profile', $this->tabs))) {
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

        if ($this->tab == 'company-holders' || ($this->multiSteps == false && in_array('company_holders', $this->tabs))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user')->get();
        }

        if ($this->tab == 'upload-options' && $this->multiSteps) {
            $this->upload_type = null;
        }

        $userExtra = $this->user->userExtra;
        $this->user_extra_id = $userExtra ? $userExtra->id : null;

        if ($userExtra) {
            if ($this->tab == 'seych-terms-and-conditions' || ($this->multiSteps == false && in_array('seych-terms-and-conditions', $this->tabs))) {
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

    public function submit()
    {
        $this->store();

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

    public function next()
    {
        $this->redirectIfNotAllowed();

        if ($this->currentStep < $this->totalStep) {
            $this->store();

            $this->currentStep++;

            $this->getData($this->currentStep);
        }
    }

    public function back()
    {
        if ($this->currentStep > 0) {
            $this->currentStep--;
            $this->getData($this->currentStep);
        }
    }

    public function store()
    {
        $this->validation($this->tab);

        $user = $this->user;
        if ($this->tab == 'seych-personal-information' || !$this->multiSteps) {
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

            $userExtra = UserExtra::firstOrNew(['user_id' => $user->id]);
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

            if (!$this->multiSteps) {
                if ($this->checkRequiredFields($this->tab)) {
                    // update strength after check required fields
                    Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
                } else {
                    Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user, '0.5');
                }
            } else {
                Application::updateApplicationStrength('profile_information->' . $this->user->id, $this->user);
            }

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
        }

        $answers_data = true;
        if ($this->tab == 'seych-source-of-income' || !$this->multiSteps) {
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
                    Application::updateApplicationStrength('source_of_income', $this->user);
                } else {
                    Application::updateApplicationStrength('source_of_income', $this->user, '0');
                }
            }
        }

        if ($this->tab == 'seych-documents' || !$this->multiSteps) {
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

            $required_documents = [
                'id_card_1',
                'utility_bill',
            ];

            if (!$this->id_wise_enabled) {
                $required_documents[] = 'id_card_2';
            }

            // return true if all required documents is uploaded
            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                Application::updateApplicationStrength('documents->' . $this->user->id, $user);
            }
        }

        if ($this->tab == 'seych-terms-and-conditions' || (!$this->multiSteps)) {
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

        // re fill required docs
        if (in_array($this->user->userCitizenship?->country_code, ['TH']) || $this->citizenship == $this->thailand) {
            if (($key = array_search('id_card_2', $required_documents)) !== false) {
                unset($required_documents[$key]);
            }
            if (($key = array_search('utility_bill', $required_documents)) !== false) {
                unset($required_documents[$key]);
            }
        }

        // return true if all required documents is uploaded
        if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
            Application::updateApplicationStrength('documents->' . $this->user->id, $user);
        }
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->user = $user;

        $this->id_wise_enabled = current_affiliate_config_key('id_wise', $user->application->affiliateWebsite?->iso);

        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();

        $this->thailand = Country::query()->where('name', 'thailand')->value('id');

        $this->ignored_proof_residence_ctes = UserDocument::$ignored_proof_residence_ctes;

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

        $this->nationalities = resolve(CountryRepositoryInterface::class)->  getAllActiveCitizenshipsPluckNameAndId(
            all: !$this->multiSteps
        );

        $this->genders = Gender::getGenders()->toArray();

        // check if user uploaded his docs
        if ($this->user->userDocumentReviews()->count() > 0 || count($this->user_documents) > 0) {
            $this->docs_saved = true;
        }

        $this->tabs = [
            'seych-personal-information',
            'seych-source-of-income',
            'seych-documents',
            'seych-terms-and-conditions',
        ];

        if ($this->id_wise_enabled && $multiSteps) {
            array_splice($this->tabs, 2, 0, 'upload-options');
        }

        $source_of_fund = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->user->application->affiliate_website_id)->pluck('id')->toArray();
        $del_val = 'seych-source-of-income';
        if (!$source_of_fund) {
            if ($key = array_search($del_val, $this->tabs)) {
                array_splice($this->tabs, $key, 1);
            }
        }

        if ($this->user->citizenship_id) {
            $this->updatedCitizinship($this->user->citizenship_id);
        }

        if (has_mobile_token()) {
            $this->tabs = array_values(
                collect($this->tabs)
                    ->reject(fn ($form) => in_array($form, [
                        'upload-options',
                        'seych-documents'
                    ]))
                    ->toArray()
            );
        }

        $this->totalStep = count($this->tabs) - 1;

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

    private function stepRules($tab)
    {
        $user_as_holder = $this->user_as_holder ? true : false;
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'seych-personal-information' => [
                // user Profile
                'first_name' => 'required|string|alpha_spaces|max:50',
                'last_name' => 'required|string|alpha_spaces|max:50',
                'first_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'second_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'third_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
                'last_name_en' => ['nullable', 'string', 'max:191', new EnglishAlphaNumberDash(), new WithoutNumbers()],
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
                'shareholding_percentage' => 'nullable|numeric|' . Rule::requiredIf($user_as_holder && $this->multiSteps),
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
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(
                        !$this->id_wise_enabled &&
                            $this->is_user
                            && !array_key_exists('id_card_1', $this->user_documents)
                            && !$this->user->can('access-corporate-account')
                    ),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(
                    !$this->id_wise_enabled &&
                        $this->is_user
                        &&
                        !array_key_exists('id_card_2', $this->user_documents)
                        &&
                        !$this->user->can('access-corporate-account')
                        &&
                        $this->user->citizenship_id != $this->thailand
                ),
                'certificate_of_incorporation' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user && !array_key_exists('certificate_of_incorporation', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_operational_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_operational_document', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_proof_address' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_proof_address', $this->user_documents) && $this->user->can('access-corporate-account')),
                'company_authorization' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('company_authorization', $this->user_documents) && $this->user->can('access-corporate-account') && count($this->company_holders_owners) > 1),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'
                    . Rule::requiredIf(
                        $this->is_user
                            && $this->user->userCitizenship?->country_code != 'TH'
                            && !array_key_exists('utility_bill', $this->user_documents)
                    ),
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'optional_utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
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

        if ($tab == 'seych-source-of-income' || !$this->multiSteps) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['seych-source-of-income']['source_of_fund_multi_answers.' . $question['id']] = null;
                    if ($question['is_required']) {
                        $rules['seych-source-of-income']['source_of_fund_multi_answers.' . $question['id']] .= 'required|';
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

        if ($tab == 'seych-terms-and-conditions' || !$this->multiSteps) {
            if ($this->politically_person == '0') {
                $rules['seych-terms-and-conditions']['politically_exposed_confirm'] = 'required|in:1';
            }
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];
            foreach ($rules as $tab => $value) {
                if (in_array(str_replace('-', '_', $tab), $this->tabs) || $tab == 'seych-personal-information') {
                    foreach ($value as $k => $r) {
                        $oneStepRules[$k] = $r;
                    }
                }
            }

            return $oneStepRules;
        }

        return $rules[$tab];
    }
}
