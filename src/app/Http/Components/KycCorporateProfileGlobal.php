<?php

namespace App\Http\Components;

use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use App\Models\CompanyDocument;
use App\Models\TemporaryUserDocument;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Models\CompanyType;
use App\Rules\StrongPassword;
use App\Rules\UnsignedInteger;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNofityCS;
use App\Models\CompanyHoldersOwners;
use App\Models\SourceOfFundQuestion;
use Illuminate\Support\Facades\Mail;
use App\Traits\WithCustomFileUploads;
use App\Traits\RedirectsImpersonationUser;
use App\Models\CompanyHoldersOwnersDocument;

/*
Account type: Corporate
Entities: Global
*/
class KycCorporateProfileGlobal extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;

    public $user;

    public $company;

    public $app_strength;

    public $seychel;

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

    public $affiliate_website_id;

    // user variables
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

    public $shareholding_percentage;

    public $front_id;

    public $back_id;

    public $passport;

    public $utility_bills;

    public $back_of_the_proof_of_identification;

    public $phone_number;

    public $post_code;

    public $user_as_holder;

    public $show_contact_docs_section = false;

    public $seychel_contact_docs = false;

    // company variables
    public $company_name;

    public $company_number;

    public $company_country;

    public $company_type;

    public $company_types;

    public $company_type_id;

    public $company_type_other_id;

    public $company_address;

    public $registered_address;

    public $company_post_code;

    public $company_phone_number;

    public $company_documents = [];

    public $all_company_documents = [];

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

    public $is_edit_holder;

    // Holder variables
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

        $this->dispatch('openModal', 'holder');
    }

    public function deleteToggle($id)
    {
        $this->holder_id = $id;
        $this->dispatch('openDeleteModal', 'holder');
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
            'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel),
            'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel),
            'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id != $this->seychel),
            'new_holder_documents.back_of_the_proof_of_identification_holders' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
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
        $user_documents = [];
        foreach ($this->new_holder_documents as $type => $uploaded_file) {
            $path = $this->storeFile($uploaded_file, 'storage/temp-user-documents');
            $name = $uploaded_file->getClientOriginalName();
            $user_documents[] = [
                'type' => $type,
                'path' => $path,
                'name' => $name,
                'documentable_id' => $user_holder->id,
                'documentable_type' => get_class($user_holder),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // insert documents
        $user_holder->temporaryDocuments()->createMany($user_documents);

        //update profile strength
        Application::updateApplicationStrength('company_holders', $this->user);

        $this->company_holders_owners[] = $user_holder;
        $this->dispatch('closeModal');
    }

    public function editHolder($id)
    {
        $this->holder = CompanyHoldersOwners::with([
            'userDocument',
            'user'
        ])->find($id);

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

            $this->dispatch('openModal', 'holder');
        }
    }

    public function updateHolder()
    {
        $this->new_holder_documents_container = $this->holder->userDocument->pluck('path', 'type')->toArray();

        $this->validate([
            'new_holder_name' => 'required|string|max:191',
            'new_holder_gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
            'new_holder_birthdate' => 'required|date|max:191',
            'new_holder_country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_address' => 'required|string|max:191',
            'new_holder_citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'new_holder_post_code' => 'required|numeric',
            'new_holder_phone' => 'required|numeric|min:12',
            'new_holder_email' => 'required|unique:company_holders_owners,email,' . $this->holder->id . ',id,deleted_at,NULL',
            'new_holder_percentage_shareholding' => 'nullable|numeric',
            'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel && !array_key_exists('id_card_1', $this->new_holder_documents_container)),
            'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->seychel && !array_key_exists('id_card_2', $this->new_holder_documents_container)),
            'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id != $this->seychel && !array_key_exists('passport', $this->new_holder_documents_container)),
            'new_holder_documents.back_of_the_proof_of_identification_holders' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'new_holder_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('utility_bill', $this->new_holder_documents_container)),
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

        if ($this->new_holder_documents) {
            foreach ($this->new_holder_documents as $type => $uploaded_file) {
                $path = $this->storeFile($uploaded_file, 'storage/user-documents');
                $exists = CompanyHoldersOwnersDocument::query()
                    ->where('type', $type)->where('company_holders_owners_id', $this->holder->id)->first();

                if ($exists) {
                    $exists->update(['path' => $path]);
                } else {
                    CompanyHoldersOwnersDocument::query()->create([
                        'type' => $type,
                        'company_holders_owners_id' => $this->holder->id,
                        'path' => $path,
                    ]);
                }
            }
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

    public function validation($form)
    {
        $this->validate($this->stepRules($form));
    }

    public function getData($step)
    {
        $this->form = $this->forms[$step];

        if ($this->form == 'profile_information' || (!$this->multiSteps && in_array('profile_information', $this->forms))) {
            $user = User::query()
            ->where('id', $this->user->id)
            ->with([
                'companyHolder',
                'application.company.companyHoldersOwners.userDocument',
                'application.company.companyHoldersOwners.country',
                'application.company.companyHoldersOwners.user.country',
            ])
            ->first();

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
            $this->company_holders_owners = $this->user->application->company?->companyHoldersOwners()?->get();
        }

        if ($this->form == 'company_profile' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $this->company_types = CompanyType::getCompanyTypes();
            $this->company_type_other_id = $this->company_types->where('key', 'other')->value('id');

            $this->company_name = $company_details->company_name;
            $this->company_number = $company_details->company_number;
            $this->company_country = $company_details->country_id;
            $this->company_address = $company_details->registered_address;
            $this->company_type = $company_details->company_type;
            $this->company_type_id = $company_details->company_type_id;

            if ($company_details->business_phone) {
                $phone = explode('-', $company_details->business_phone);
                $this->company_post_code = $phone[0] ?? '';
                $this->company_phone_number = $phone[1] ?? '';
            }
        }

        if ($this->form == 'source_of_income' || ($this->multiSteps == false && in_array('source_of_income', $this->forms))) {
            $this->source_of_fund_questions = [];
            $source_of_fund = SourceOfFundQuestion::getTranslatedContent(SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)->get(), session('locale'));

            foreach ($source_of_fund as $question) {
                $question->answers = $question->getTranslatedAnswers(session('locale'))->toArray();
                $this->source_of_fund_questions[] = $question->toArray();
            }

            $user_answers = $this->user->userSourceOfFundAnswers()->with(['sourceOfFundQuestion'])->get()->groupBy('source_of_fund_question_id');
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

        if ($this->form == 'company_holders' || ($this->multiSteps == false && in_array('company_holders', $this->forms))) {
            if ($this->user->can('access-global-regulation') && $this->user->can('access-corporate-account')) {
                $this->seychel_holder_docs_section = true;
            }
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with(['user', 'userDocument', 'country'])->get();
        }

        if ($this->form == 'company_documents' || ($this->multiSteps == false && in_array('company_documents', $this->forms))) {
            $this->all_company_documents = $this->company->companyDocuments->pluck('path', 'type')->toArray();
        }
    }

    public function submit()
    {
        $this->store();

        $this->clearTemp();

        if (auth()->user()?->can('access-user-account')) {
            dispatch(new IdwiseUploadTemporaryUserDocumentJob($this->user));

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

    public function next()
    {
        $this->redirectIfNotAllowed();

        $this->store();

        if ($this->currentStep < $this->totalStep) {
            $this->currentStep++;
            $this->form = $this->forms[$this->currentStep];
            $this->getData($this->currentStep);
        }
    }

    public function back()
    {
        if ($this->currentStep > 0) {
            $this->currentStep--;
            $this->form = $this->forms[$this->currentStep];
            $this->getData($this->currentStep);
        }
    }

    public function store()
    {
        $this->validation($this->form);

        if ($this->form == 'profile_information' || ($this->multiSteps == false && in_array('profile_information', $this->forms))) {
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
                Application::updateApplicationStrength('company_holders', $user, 0);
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

            // store user docs
            if ($this->front_id) {
                $path = $this->storeFile($this->front_id, 'storage/temp-user-documents');
                $name = $this->front_id?->getClientOriginalName() ?? 'front_id';
                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'id_card_1',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['id_card_1'] = $path;
            }

            if ($this->other_document) {
                $path = $this->storeFile($this->other_document, 'storage/temp-user-documents');
                $name = $this->other_document?->getClientOriginalName() ?? 'others';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'others',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['others'] = $path;
            }

            if ($this->back_id) {
                $path = $this->storeFile($this->back_id, 'storage/temp-user-documents');
                $name = $this->back_id?->getClientOriginalName() ?? 'back_id';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'id_card_2',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['id_card_2'] = $path;
            }

            if ($this->passport) {
                $path = $this->storeFile($this->passport, 'storage/temp-user-documents');
                $name = $this->passport?->getClientOriginalName() ?? 'passport';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'passport',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['passport'] = $path;
            }

            if ($this->utility_bills) {
                $path = $this->storeFile($this->utility_bills, 'storage/temp-user-documents');
                $name = $this->utility_bills?->getClientOriginalName() ?? 'utility_bill';

                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'utility_bill',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['utility_bill'] = $path;
            }

            if ($this->back_of_the_proof_of_identification) {
                $path = $this->storeFile($this->back_of_the_proof_of_identification, 'storage/temp-user-documents');
                $name = $this->back_of_the_proof_of_identification?->getClientOriginalName() ?? 'back_of_the_proof_of_identification';
                TemporaryUserDocument::query()->updateOrCreate([
                    'documentable_id' => $this->user->id,
                    'documentable_type' => get_class($this->user),
                    'type' => 'back_of_the_proof_of_identification',
                ], [
                    'path' => $path,
                    'name' => $name,
                ]);

                $this->user_documents['back_of_the_proof_of_identification'] = $path;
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
                Application::updateApplicationStrength('documents->' . $user->id, $user);
            }
        }

        if ($this->form == 'company_documents' || ($this->multiSteps == false && in_array('company_documents', $this->forms))) {
            if ($this->certificate_of_incorporation) {
                $path = $this->storeFile($this->certificate_of_incorporation, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'certificate_of_incorporation',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['certificate_of_incorporation'] = $path;
            }

            if ($this->memorandum_of_association) {
                $path = $this->storeFile($this->memorandum_of_association, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'memorandum_of_association',
                ], [
                    'path' => $path,
                ]);

                $this->company_documents['memorandum_of_association'] = $path;
            }

            if ($this->articles_of_association) {
                $path = $this->storeFile($this->articles_of_association, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'articles_of_association',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['articles_of_association'] = $path;
            }

            if ($this->certificate_of_good_standing) {
                $path = $this->storeFile($this->certificate_of_good_standing, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'certificate_of_good_standing',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['certificate_of_good_standing'] = $path;
            }

            if ($this->board_resolution) {
                $path = $this->storeFile($this->board_resolution, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'board_resolution',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['board_resolution'] = $path;
            }

            if ($this->list_of_directors) {
                $path = $this->storeFile($this->list_of_directors, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'list_of_directors',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['list_of_directors'] = $path;
            }

            if ($this->company_objectives) {
                $path = $this->storeFile($this->company_objectives, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'company_objectives',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['company_objectives'] = $path;
            }

            if ($this->proof_of_listing) {
                $path = $this->storeFile($this->proof_of_listing, 'storage/company-documents');
                CompanyDocument::updateOrCreate([
                    'company_id' => $this->company->id,
                    'type' => 'proof_of_listing',
                ], [
                    'path' => $path,
                ]);

                $this->all_company_documents['proof_of_listing'] = $path;
            }

            // get required docs and assign them in array and update profile strength with documents key
            if (isset($this->all_company_documents['articles_of_association'], $this->all_company_documents['certificate_of_good_standing'])) {
                Application::updateApplicationStrength('company_documents', $this->user);
            }
        }
        if ($this->form == 'company_profile' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $company_details->company_name = $this->company_name;
            $company_details->company_number = $this->company_number;
            $company_details->country_id = $this->company_country;
            $company_details->business_phone = $this->company_post_code . '-' . $this->company_phone_number;
            $company_details->registered_address = $this->company_address;
            $company_details->company_type = $this->company_type;
            $company_details->company_type_id = $this->company_type_id;
            $company_details->save();

            if (isset($company_details->company_name, $company_details->company_name, $company_details->company_number, $company_details->country_id,
                $company_details->business_phone, $company_details->registered_address)) {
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
                Application::updateApplicationStrength('source_of_income', $this->user);
            }
        }

        if ($this->form == 'company_holders' || (!$this->multiSteps && in_array('company_holders', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user')->get();

            if ($company->companyHoldersOwners()->with('user')->exists()) {
                Application::updateApplicationStrength('company_holders', $this->user);
            } else {
                Application::updateApplicationStrength('company_holders', $this->user, '0');
            }
        }
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->user = $user;
        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')->toArray();
        $this->company_documents = optional($this->user->application->company)->companyDocuments()?->pluck('path', 'type')?->toArray() ?? [];
        $this->seychel = Country::query()->where('name', 'Seychelles')->value('id');

        $this->affiliate_website_id = $user->application->affiliate_website_id;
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

        $this->forms = [
            'profile_information',
            'company_profile',
            'company_holders',
            'source_of_income',
            'company_documents',
        ];
        $source_of_fund = SourceOfFundQuestion::query()->where('affiliate_website_id', $this->affiliate_website_id)
            ->pluck('id')->toArray();
        $del_val = 'source_of_income';
        if (!$source_of_fund) {
            if ($key = array_search($del_val, $this->forms)) {
                array_splice($this->forms, $key, 1);
            }
        }

        $this->totalStep = count($this->forms);
        $this->form = $this->forms[$this->currentStep];
        $this->getData($this->currentStep);
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-corporate-profile-global');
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
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        if ($form == 'source_of_income' || !$this->multiSteps) {
            foreach ($this->source_of_fund_questions as $question) {
                if ($question['type'] == 'checkbox') {
                    $rules['source_of_income']['source_of_fund_multi_answers.' . $question['id']] = ($question['is_required'] ? 'required' : 'nullable');
                } else {
                    $variable_name = 'source_of_fund_answers.' . ($question['has_answer'] ? 'source_of_fund_answer_id-' : 'answer_text-') . $question['id'];
                    $rule_text = $question['is_required'] ? 'required' : 'nullable';
                    if ($question['has_answer']) {
                        $rule_text .= '|exists:source_of_fund_answers,id,deleted_at,NULL';
                    } else {
                        $rule_text .= $question['type'] == 'text' ? '|string|max:191' : '|numeric|min:1';
                    }
                    $rules['source_of_income'][$variable_name] = $rule_text;
                }
            }
        }

        $rules = [
            'profile_information' => [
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
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|' .Rule::requiredIf($this->multiSteps),
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
                // user Address
                'citizenship' => 'nullable|numeric|exists:countries,id,deleted_at,NULL|' .Rule::requiredIf($this->multiSteps),
                'country' => ['required', 'exists:countries,id,deleted_at,NULL'],
                'city' => 'nullable|string|max:191|' .Rule::requiredIf($this->multiSteps),
                'address' => 'nullable|string|max:191|' .Rule::requiredIf($this->multiSteps),
                //holder details
                'user_as_holder' => 'nullable',
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
                'shareholding_percentage' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship != $this->seychel && $this->is_user && !array_key_exists('passport', $this->user_documents)),
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship == $this->seychel && $this->is_user && !array_key_exists('id_card_1', $this->user_documents)),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship == $this->seychel && $this->is_user && !array_key_exists('id_card_2', $this->user_documents)),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('utility_bill', $this->user_documents)),
                'back_of_the_proof_of_identification' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            ],

            'source_of_income' => $rules['source_of_income'] ?? [],

            'company_profile' => [
                'company_name' => 'required|string',
                'company_number' => 'nullable|string|'.Rule::requiredIf($this->multiSteps),
                'company_country' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                'company_address' => 'nullable|string|'.Rule::requiredIf($this->multiSteps),
                'company_post_code' => 'nullable|numeric|'.Rule::requiredIf($this->multiSteps),
                'company_phone_number' => 'nullable|numeric|'.Rule::requiredIf($this->multiSteps),
            ],

            'company_holders' => [
                'company_holders_owners' => ['array', $this->user_as_holder ? 'min:0' : 'min:1'],
            ],

            'company_documents' => [
                'certificate_of_incorporation' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'memorandum_of_association' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'articles_of_association' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('articles_of_association', $this->company_documents)),
                'certificate_of_good_standing' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('certificate_of_good_standing', $this->company_documents)),
                'board_resolution' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'list_of_directors' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'company_objectives' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'proof_of_listing' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            ],
        ];

        if (!$this->multiSteps) {
            $oneStepRules = [];

            array_merge($rules, [
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL',
            ]);

            $rules['source_of_income'] = [];
            $rules['company_holders'] = [];

            foreach ($rules as $rule) {
                foreach ($rule as $key => $value) {
                    $oneStepRules[$key] = $value;
                }
            }

            return $oneStepRules;
        }

        return $rules[$form];
    }
}
