<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\Application;
use App\Models\CompanyDocument;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\CompanyType;
use App\Models\Country;
use App\Models\Gender;
use App\Models\Role;
use App\Models\SourceOfFundQuestion;
use App\Models\User;
use App\Models\UserDocument;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Traits\RedirectsImpersonationUser;
use App\Traits\WithCustomFileUploads;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;
use App\Traits\HandlesKycStepNavigation;

/*
Account type: Corporate & Agent (Corporate)
Entities: Africa
*/
class KycCorporateProfileAfrica extends Component
{
    use RedirectsImpersonationUser;
    use WithCustomFileUploads;
    use HandlesKycStepNavigation;

    public $shouldDisableEmailAndPhone;

    public $isIdWiseEnabled = false;

    public $user;

    public $company;

    public $app_strength;

    public $seychel;

    public $genders;

    public $user_documents;

    public $completed_profile;

    public $form;

    public $countries;

    public $currentStep = 0;

    public $multiSteps;

    public $forms;

    public $totalStep;

    public $is_user;

    public $affiliate_website_id;

    public $password = '';

    public $first_name;

    public $last_name;

    public $email;

    public $gender_id;

    public $birthdate;

    public $country;

    public $citizenship;

    public $address;

    public $city;

    public $ownership_structure;

    public $kra_pin;

    public $bank_statement;

    public $company_proof_address_africa;

    public $shareholding_percentage;

    public $front_id;

    public $back_id;

    public $passport;

    public $utility_bills;

    public $back_of_the_proof_of_identification;

    public $phone_number;

    public $post_code;

    public $user_as_holder;

    public $company_docs;

    public $show_contact_docs_section = false;

    public $seychel_contact_docs = false;

    // company variables
    public $company_name;

    public $company_number;

    public $company_country;

    public $company_type;

    public $other_company_type;

    public $company_types;

    public $company_type_id;

    public $company_address;

    public $registered_address;

    public $company_post_code;

    public $company_phone_number;

    public $company_documents = [];

    public $all_company_documents = [];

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

    public $is_edit_holder;

    public $holder;

    public $other_document;

    public $holder_id;

    public $company_holders_owners;

    public $seychel_holder_docs_section = false;

    public $seychel_holder_docs = false;

    // company docs
    public $certificate_of_incorporation;

    public $memorandum_of_association;

    public $articles_of_association;

    public $certificate_of_good_standing;

    public $board_resolution;

    public $list_of_directors;

    public $company_objectives;

    public $proof_of_listing;

    // source of fund questions
    public $source_of_fund_questions;

    public $source_of_fund_answers = [];

    public $source_of_fund_multi_answers = [];

    public $app_verification = 1;

    public $nationalities;

    public $stepsStatus = [];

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
        $this->dispatch('closeModal');
    }

    public function deleteToggle($id)
    {
        $this->holder_id = $id;
        $this->dispatch('openDeleteModal', data: 'holder');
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
            'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel),
            'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel),
            'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id != $this->seychel),
            'new_holder_documents.back_of_the_proof_of_identification_holders' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
        ]);

        $companyHolder = [
            'company_id' => $this->user->application->company()->first()->id,
            'name' => $this->new_holder_name,
            'email' => $this->new_holder_email,
            'phone' => $this->new_holder_post_code.'-'.$this->new_holder_phone,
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
            $this->prepareUserDocument(
                id : $user_holder->id,
                documentable: $user_holder,
                file: $uploaded_file,
                type: $type,
                path: 'user-documents',
                modelName: CompanyHoldersOwnersDocument::class,
                forgingKey: 'company_holders_owners_id',
                defaultName: null,
                isIdWiseEnabled: $this->isIdWiseEnabled,
                returnOnlyPath: false,
            );
        }

        // update profile strength
        Application::updateApplicationStrength('company_holders', $this->user);

        // Reload company holders with relationships to avoid lazy loading issues
        $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()
            ->with(['user', 'userDocument', 'country'])
            ->get();

        $this->dispatch('closeModal');
    }

    public function editHolder($id)
    {
        $this->holder = CompanyHoldersOwners::with('userDocument')->find($id);

        $this->is_edit_holder = true;

        if ($this->holder->user_id) {
            $this->currentStep = 0;
            $this->getData($this->currentStep);
            $this->dispatch('scrollTo', data: 'profile_information');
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
            $this->new_holder_documents_container = $this->holder->userDocument->pluck('path', 'type')
                ->map(fn ($value, $key) => [
                    'path' => asset('/storage/user-documents/'.$value),
                    'file_name' => $value,
                ])->toArray();

            if (blank($this->new_holder_documents_container)) {
                $this->new_holder_documents_container = $this->holder->temporaryDocuments()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/temp-user-documents/'.$value),
                        'file_name' => $value,
                    ])->toArray();
            }

            $this->dispatch('openModal', data: 'holder');
        }
    }

    public function updateHolder()
    {
        $this->new_holder_documents_container = $this->holder->userDocument->pluck('path', 'type')
            ->map(fn ($value, $key) => [
                'path' => asset('/storage/user-documents/' . $value),
                'file_name' => $value,
            ])->toArray();

        if (blank($this->new_holder_documents_container)) {
            $this->new_holder_documents_container = $this->holder->temporaryDocuments()->pluck('path', 'type')
                ->map(fn ($value, $key) => [
                    'path' => asset('/storage/temp-user-documents/' . $value),
                    'file_name' => $value,
                ])->toArray();
        }

        $this->validate([
            'new_holder_name' => 'required|string|max:191',
            'new_holder_gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
            'new_holder_birthdate' => 'required|date|max:191',
            'new_holder_country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_address' => 'required|string|max:191',
            'new_holder_citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_post_code' => 'required|numeric',
            'new_holder_phone' => 'required|numeric|min:12',
            'new_holder_email' => 'required|unique:company_holders_owners,email,'.$this->holder->id.',id,deleted_at,NULL',
            'new_holder_percentage_shareholding' => 'nullable|numeric',
            'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel && !array_key_exists('id_card_1', $this->new_holder_documents_container)),
            'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel && !array_key_exists('id_card_2', $this->new_holder_documents_container)),
            'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->new_holder_citizenship_id != $this->seychel && !array_key_exists('passport', $this->new_holder_documents_container)),
            'new_holder_documents.back_of_the_proof_of_identification_holders' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf(!array_key_exists('utility_bill', $this->new_holder_documents_container)),
        ]);

        $this->holder->name = $this->new_holder_name;
        $this->holder->email = $this->new_holder_email;
        $this->holder->phone = $this->new_holder_post_code.'-'.$this->new_holder_phone;
        $this->holder->gender_id = $this->new_holder_gender_id;
        $this->holder->birthdate = $this->new_holder_birthdate;
        $this->holder->citizenship_id = $this->new_holder_citizenship_id;
        $this->holder->country_id = $this->new_holder_country_id;
        $this->holder->address = $this->new_holder_address;
        $this->holder->percentage_shareholding = $this->new_holder_percentage_shareholding;

        $this->holder->save();

        if ($this->new_holder_documents) {
            foreach ($this->new_holder_documents as $type => $uploaded_file) {
                $this->prepareUserDocument(
                    id: $this->holder->id,
                    documentable: $this->holder,
                    file: $uploaded_file,
                    type: $type,
                    path: 'user-documents',
                    modelName: CompanyHoldersOwnersDocument::class,
                    forgingKey: 'company_holders_owners_id',
                    defaultName: null,
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );
            }
        }

        $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with([
            'user',
            'userDocument',
        ])->get();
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

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-corporate-profile-africa');
    }

    public function validation($form)
    {
        $this->validate($this->stepRules($form));
    }

    public function getData($step)
    {
        $this->form = $this->forms[$step];

        if ($this->form == 'profile_information' || (!$this->multiSteps && in_array('profile_information', $this->forms))) {
            $user = $this->user;
            $this->first_name = $user->first_name;
            $this->last_name = $user->last_name;
            $this->email = $user->email;
            $this->gender_id = $user->gender_id;
            $this->birthdate = $this->user->birthdate;
            $this->country = $user->country_id;
            $this->citizenship = $user->citizenship_id;
            $this->address = $user->address;
            $this->city = $user->city;

            $this->show_contact_docs_section = true;
            if ($this->user->citizenship_id == $this->seychel) {
                $this->seychel_contact_docs = true;
            } else {
                $this->seychel_contact_docs = false;
            }

            if ($user->phone) {
                $phone = explode('-', (string) $user->phone);
                $this->post_code = $phone[0] ?? '';
                $this->phone_number = $phone[1] ?? '';
            }

            $this->shareholding_percentage = $user->companyHolder->percentage_shareholding ?? '';
            $this->user_as_holder = $user->companyHolder ? true : false;

            $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;
            $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with('userDocument', 'user')->get();
        }

        if ($this->form == 'company_profile' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $website_id = $this->user->application->affiliate_website_id;
            $this->company_types = CompanyType::getTranslatedContent(CompanyType::whereJsonContains('websites', (string) $website_id)->get(), session('locale'))
                ->pluck('type', 'id')
                ->toArray();

            $this->company_name = $company_details->company_name;
            $this->company_number = $company_details->company_number;
            $this->company_country = $company_details->country_id;
            $this->company_address = $company_details->registered_address;
            $this->company_type = $company_details->company_type;
            $this->company_type_id = $company_details->company_type_id;

            if ($company_details->company_type) {
                $this->other_company_type = true;
            }

            if ($company_details->business_phone) {
                $phone = explode('-', $company_details->business_phone);
                $this->company_post_code = $phone[0] ?? '';
                $this->company_phone_number = $phone[1] ?? '';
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

        if ($this->form == 'company_holders' || ($this->multiSteps == false && in_array('company_holders', $this->forms))) {
            if ($this->user->can('access-global-regulation') && $this->user->can('access-corporate-account')) {
                $this->seychel_holder_docs_section = true;
            }
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()
                ->with(['user', 'userDocument', 'country', 'temporaryDocuments'])
                ->get();
        }

        if ($this->form == 'company_documents' || ($this->multiSteps == false && in_array('company_documents', $this->forms))) {
            $this->company = $this->user->application->company()->first();
            $this->all_company_documents = $this->company->companyDocuments->pluck('path', 'type')->toArray();
        }
    }

    public function submit()
    {
        $this->store();

        $this->clearTemp();

        if ($this->isDocumentsDirty) {
            dispatch(new IdwiseUploadTemporaryUserDocumentJob($this->user));
        }

        if (auth()->user()?->can('access-user-account')) {
            if (has_mobile_token()) {
                $this->dispatch('onboardingCompleted');

                session()->flash('info', trans('content.updated_successfully'));

                return;
            }

            return redirect(route('dashboard'));
        }

        session()->flash('success', trans('content.profile_info_updated_successfully'));

        return redirect()->route('manage-applications.show', [$this->user->application_id, 'application-information']);
    }

    public function store()
    {
        $this->validation($this->form);

        if ($this->form == 'profile_information' || (!$this->multiSteps && in_array('profile_information', $this->forms))) {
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

            if ($this->user_as_holder) {
                CompanyHoldersOwners::updateOrCreate(['user_id' => $user->id], [
                    'percentage_shareholding' => $this->shareholding_percentage,
                    'company_id' => $user->application->company->id,
                ]);
                if (!empty($this->shareholding_percentage)) {
                    Application::updateApplicationStrength('company_holders', $user);
                } else {
                    Application::updateApplicationStrength('company_holders', $user, '0');
                }
            } else {
                CompanyHoldersOwners::query()->where('user_id', $user->id)->delete();
                if (count($user->application->company->companyHoldersOwners) == 0) {
                    Application::updateApplicationStrength('company_holders', $user, 0);
                }
            }

            if (!$this->multiSteps) {
                if ($this->checkRequiredFields($this->form)) {
                    // update strength after check required fields
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('profile_information->'.$this->user->id, $this->user);
                } else {
                    Application::updateApplicationStrength('profile_information->'.$this->user->id, $this->user, '0.5');
                }
            } else {
                $this->markStepCompleted();
                Application::updateApplicationStrength('profile_information->'.$this->user->id, $this->user);
            }

            // store user docs
            if ($this->front_id) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->front_id,
                    type: 'id_card_1',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    defaultName: 'front_id',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['id_card_1'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            if ($this->other_document) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->other_document,
                    type: 'others',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['others'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            if ($this->back_id) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->back_id,
                    type: 'id_card_2',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    defaultName: 'back_id',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['id_card_2'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            if ($this->passport) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->passport,
                    type: 'passport',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    defaultName: 'passport',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['passport'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            if ($this->utility_bills) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->utility_bills,
                    type: 'utility_bill',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    defaultName: 'utility_bill',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['utility_bill'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            if ($this->back_of_the_proof_of_identification) {
                $path = $this->prepareUserDocument(
                    id: $this->user->id,
                    documentable: $this->user,
                    file: $this->back_of_the_proof_of_identification,
                    type: 'back_of_the_proof_of_identification',
                    path: 'user-documents',
                    modelName: UserDocument::class,
                    forgingKey: 'user_id',
                    defaultName: 'back_of_the_proof_of_identification',
                    isIdWiseEnabled: $this->isIdWiseEnabled,
                    returnOnlyPath: false,
                );

                $this->user_documents['back_of_the_proof_of_identification'] = [
                    'path' => asset($path['path']),
                    'file_name' => $path['name'],
                ];
            }

            // check if user or admin upload all document
            if ($this->citizenship == $this->seychel) {
                $required_documents = [
                    'id_card_1',
                    'id_card_2',
                    'utility_bill',
                ];
            } else {
                $required_documents = ['passport', 'utility_bill'];
            }

            // return true if all required documents is uploaded
            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->'.$user->id, $user);
            }
        }

        if ($this->form == 'company_documents' || (!$this->multiSteps && in_array('company_documents', $this->forms))) {
            foreach ($this->company_docs as $document) {
                if ($this->$document) {
                    $path = $this->storeFile($this->$document, 'storage/company-documents');
                    CompanyDocument::updateOrCreate([
                        'company_id' => $this->company->id,
                        'type' => $document,
                    ], [
                        'path' => $path,
                    ]);

                    $this->all_company_documents[$document] = $path;
                }
            }
            // check if uploaded docs are equal to required
            if (array_keys($this->all_company_documents) == $this->company_docs) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_documents', $this->user);
            }
        }

        if ($this->form == 'company_profile' || (!$this->multiSteps && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $company_details->company_name = $this->company_name;
            $company_details->company_number = $this->company_number;
            $company_details->country_id = $this->company_country;
            $company_details->business_phone = $this->company_post_code.'-'.$this->company_phone_number;
            $company_details->registered_address = $this->company_address;
            $company_details->company_type = $this->company_type;
            $company_details->company_type_id = $this->company_type_id;
            $company_details->save();

            if (isset($company_details->company_name, $company_details->company_name, $company_details->company_number, $company_details->country_id,
                $company_details->business_phone, $company_details->registered_address)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_profile', $this->user);
            }
        }

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            $this->source_of_fund_answers = array_filter($this->source_of_fund_answers);
            $postArr = array_map('array_filter', $this->source_of_fund_multi_answers);
            $this->source_of_fund_multi_answers = array_filter($postArr);
        }

        if ($this->form == 'source_of_income' || !$this->multiSteps) {
            $user = $this->user;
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
            if ($user->userSourceOfFundAnswers()->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('source_of_income', $this->user);
            }
        }

        if ($this->form == 'company_holders' || (!$this->multiSteps && in_array('company_holders', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user')->get();

            if ($company->companyHoldersOwners()->with('user')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_holders', $this->user);
            } else {
                Application::updateApplicationStrength('company_holders', $this->user, '0');
            }
        }
        UserProfileInformationUpdated::dispatch($this->user->application);
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->isIdWiseEnabled = (bool) affiliate_config_key('idwise_corporate_enabled', 'africa');

        $this->user = $user;

        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')
            ->map(fn ($value, $key) => [
                'path' => asset('/storage/user-documents/'.$value),
                'file_name' => $value,
            ])->toArray();

        if (blank($this->user_documents)) {
            $this->user_documents = $this->user->temporaryDocuments()->pluck('path', 'type')
                ->map(fn ($value, $key) => [
                    'path' => asset('/storage/temp-user-documents/'.$value),
                    'file_name' => $value,
                ])->toArray();

            if (count($this->user_documents) > 0 && $this->isDocumentsDirty) {
                $this->isDocumentsDirty = true;
            }
        }

        $this->company_documents = $this->user->application->company->companyDocuments()->pluck('path', 'type')->toArray();
        $this->seychel = Country::query()->where('name', 'Seychelles')->value('id');
        $this->affiliate_website_id = $user->application?->affiliate_website_id;
        $this->source_of_fund_questions = SourceOfFundQuestion::getTranslatedContent(SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(), session('locale'));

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

        $this->forms = [
            'profile_information',
            'company_profile',
            'company_holders',
            'source_of_income',
            'company_documents',
        ];

        $this->company_docs = [
            'certificate_of_incorporation',
            'articles_of_association',
            'ownership_structure',
            'kra_pin',
            'bank_statement',
            'board_resolution',
            'company_proof_address_africa',
        ];

        $this->totalStep = count($this->forms);
        $this->form = $this->forms[$this->currentStep];

        $missing = $this->getMissingStrengthForms();

        $this->currentStep = $this->resolveCurrentStep(
            $missing,
            $this->forms,
            $this->multiSteps,
            $this->isIdWiseEnabled
        );

        $formToStrengthKey = [
            'profile_information' => 'profile_information',
            'company_profile' => 'company_profile',
            'company_holders' => 'company_holders',
            'source_of_income' => 'source_of_income',
            'company_documents' => 'company_documents',
        ];

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength,
            $formToStrengthKey
        );

        $this->getData($this->currentStep);
    }

    public function updatedCitizenship()
    {
        $this->show_contact_docs_section = true;

        if ($this->citizenship) {
            if ($this->citizenship == $this->seychel) {
                $this->seychel_contact_docs = true;
            } else {
                $this->seychel_contact_docs = false;
            }
        }
    }

    public function updatedNewHolderCitizenshipId()
    {
        if ($this->new_holder_citizenship_id) {
            if ($this->new_holder_citizenship_id == $this->seychel) {
                $this->seychel_holder_docs = true;
            } else {
                $this->seychel_holder_docs = false;
            }
        }
    }

    public function updatedCompanyTypeId($company_type_id)
    {
        $company_type = CompanyType::find($company_type_id);
        if ($company_type?->key == 'other') {
            $this->other_company_type = true;
        } else {
            $this->other_company_type = false;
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
                'birthdate',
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

    private function stepRules($form)
    {
        $user_as_holder = $this->user_as_holder ? true : false;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'profile_information' => [
                // user Profile
                'first_name' => 'required|string|alpha_spaces|max:50',
                'last_name' => 'required|string|alpha_spaces|max:50',
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,'.$this->user->id.',id,deleted_at,NULL',
                'post_code' => [
                    'required',
                    'string',
                    'regex:/^\+?[0-9]{1,5}$/',
                ],
                'phone_number' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|'.Rule::requiredIf($this->multiSteps),
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
                // user Address
                'citizenship' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                'country' => ['required', 'exists:countries,id,deleted_at,NULL'],
                'city' => 'nullable|string|max:191|'.Rule::requiredIf($this->multiSteps),
                'address' => 'nullable|string|max:191|'.Rule::requiredIf($this->multiSteps),
                // holder details
                'user_as_holder' => 'nullable',
                'password' => [
                    'nullable',
                    'confirmed',
                    'min:8',
                    new StrongPassword($this->user),
                ],
                'shareholding_percentage' => 'nullable|numeric|'.Rule::requiredIf($user_as_holder && $this->multiSteps),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->citizenship != $this->seychel && $this->is_user && !array_key_exists('passport', $this->user_documents)),
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->citizenship == $this->seychel && $this->is_user && !array_key_exists('id_card_1', $this->user_documents)),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->citizenship == $this->seychel && $this->is_user && !array_key_exists('id_card_2', $this->user_documents)),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|'.Rule::requiredIf($this->is_user && !array_key_exists('utility_bill', $this->user_documents)),
                'back_of_the_proof_of_identification' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            ],

            'source_of_income' => [
                'source_of_fund_answers.*' => 'nullable',
            ],

            'company_profile' => [
                'company_name' => 'required|string',
                'company_type_id' => 'required|exists:company_types,id,deleted_at,NULL',
                'company_number' => 'nullable|string|'.Rule::requiredIf($this->multiSteps),
                'company_country' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                'company_address' => 'nullable|string|'.Rule::requiredIf($this->multiSteps),
                'company_post_code' => 'nullable|numeric|'.Rule::requiredIf($this->multiSteps),
                'company_phone_number' => 'nullable|numeric|'.Rule::requiredIf($this->multiSteps),
                'company_type' => 'nullable',
            ],

            'company_holders' => [
                'company_holders_owners' => ['array', $this->user_as_holder || !$this->multiSteps ? 'min:0' : 'min:1'],
            ],

            'company_documents' => [
                'certificate_of_incorporation' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->certificate_of_incorporation &&
                        !array_key_exists('certificate_of_incorporation', $this->all_company_documents))
                ),
                'articles_of_association' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->articles_of_association &&
                        !array_key_exists('articles_of_association', $this->all_company_documents))
                ),
                'ownership_structure' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->ownership_structure &&
                        !array_key_exists('ownership_structure', $this->all_company_documents))
                ),
                'kra_pin' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->kra_pin &&
                        !array_key_exists('kra_pin', $this->all_company_documents))
                ),
                'bank_statement' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->bank_statement &&
                        !array_key_exists('bank_statement', $this->all_company_documents))
                ),
                'board_resolution' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->board_resolution &&
                        !array_key_exists('board_resolution', $this->all_company_documents))
                ),
                'company_proof_address_africa' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288 |'.Rule::requiredIf(
                    $this->multiSteps &&
                    (!$this->company_proof_address_africa &&
                        !array_key_exists('company_proof_address_africa', $this->all_company_documents))
                ),
            ],
        ];

        if (!empty($this->source_of_fund_questions) && ($form == 'source_of_income' || !$this->multiSteps)) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['source_of_income']['source_of_fund_multi_answers.'.$question['id']] = ($question['is_required'] ? 'required' : 'nullable');
                } else {
                    $variable_name = 'source_of_fund_answers.'.($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-').$question['id'];
                    $rule_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rule_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rule_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric';
                    }
                    $rules['source_of_income'][$variable_name] = $rule_text;
                }
            }
        }

        if ($this->other_company_type) {
            $rules['company_profile']['company_type'] .= '|required|string|max:191';
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];

            array_merge($rules, [
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
            ]);

            foreach ($rules as $rule) {
                foreach ($rule as $key => $value) {
                    if (!empty($key)) {
                        $oneStepRules[$key] = $value;
                    }
                }
            }

            return $oneStepRules;
        }

        return $rules[$form];
    }
}
