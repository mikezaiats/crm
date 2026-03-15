<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Jobs\IdwiseUploadTemporaryUserDocumentJob;
use App\Models\CompanyDocument;
use App\Models\UserDocument;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Exception;
use Carbon\Carbon;
use App\Models\Role;
use App\Models\User;
use App\Models\Gender;
use App\Models\Country;
use Livewire\Component;
use App\Models\Province;
use App\Models\UserExtra;
use App\Rules\UniquePhone;
use App\Models\Application;
use App\Models\CompanyType;
use App\Models\CompanyExtra;
use App\Rules\StrongPassword;
use App\Models\BusinessSector;
use App\Models\CompanyManager;
use App\Rules\UnsignedInteger;
use Illuminate\Validation\Rule;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\CompanyHoldersOwners;
use Illuminate\Support\Facades\Mail;
use App\Traits\WithCustomFileUploads;
use App\Models\CompanyManagerDocument;
use App\Models\CompanyHoldersOwnersExtra;
use App\Models\CompanyAuthorizedSignatory;
use App\Traits\RedirectsImpersonationUser;
use App\Models\CompanyAuthorizedIndividual;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\CompanyAuthorizedSignatoryDocument;
use App\Models\CompanyAuthorizedIndividualDocument;
use App\Traits\HandlesKycStepNavigation;

/*
Account type: Corporate & Agent (Corporate)
Entities: Jsc
*/

class KycCorporateProfileJsc extends Component
{
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use HandlesKycStepNavigation;

    public $shouldDisableEmailAndPhone;

    public $isIdWiseEnabled = false;

    public $user;

    public $data;

    public $company;

    public $company_types;

    public $app_strength;

    public $company_sectors;

    public $genders;

    public $extra_holder;

    public $is_edit_holder_extra;

    public $user_documents;

    public $completed_profile;

    public $form;

    public $countries;

    public $company_id;

    public $nationalities;

    public $jordan;

    public $individual_documents;

    public $signatory_documents;

    public $manager_documents;

    public $american_nationality;

    public $currentStep = 0;

    public $multiSteps;

    public $forms;

    public $totalStep;

    public $is_user;

    public $today_trials;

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

    public $shareholding_percentage;

    public $front_id;

    public $back_id;

    public $passport;

    public $show_user_as_holder_fields = false;

    public $utility_bills;

    public $back_of_the_proof_of_identification;

    public $phone_number;

    public $post_code;

    public $user_as_holder;

    public $affiliate_company;

    public $affiliate_website;

    public $affiliate_additional_info;

    public $jo_user_docs;

    public $show_contact_docs_section = false;

    public $jo_contact_docs = false;

    public $occupation;

    public $identification;

    public $issue_date;

    public $expiry_date;

    public $subsidiary_name;

    public $equity;

    public $is_public_private_company;

    public $province_id;

    public $company_name;

    public $company_trade_name;

    public $company_type;

    public $company_type_id;

    public $company_sector_id;

    public $company_sector_other_id;

    public $company_sector;

    public $company_type_other_id;

    public $is_parent;

    public $nationality_id;

    public $other_document;

    public $company_documents = [];

    public $all_company_documents = [];

    public $company_national_number;

    public $registration_number;

    public $registration_date;

    public $country_of_origin;

    public $registration_authority;

    public $parent_registration_number;

    public $parent_registration_date;

    public $is_operating_subsidiary;

    // address data
    public $registered_address;

    public $main_operation_address;

    public $parent_address;

    public $mail_box;

    public $mail_city;

    public $postal_code;

    public $company_email;

    public $website;

    public $company_mobile;

    public $company_telephone;

    public $company_fax;

    //details
    public $profession_license_number;

    public $profession_license_issue_date;

    public $profession_license_expiry_date;

    public $capital;

    public $company_objectives;

    public $list_in_stock_market;

    public $stock_market_name;

    // company extra data
    public $jordan_nationality;

    public $show_jo_nationality_fields;

    public $show_nationality_field;

    public $show_registration_authority_field;

    public $show_un_jo_nationality_fields;

    public $show_registration_fields;

    public $show_parent_registration_fields;

    public $america_country;

    public $show_address_fields;

    public $show_stock_market_name = false;

    public $public_private_company = [];

    public $public_private_type;

    public $new_holder_name;

    public $new_holder_email;

    public $new_holder_post_code;

    public $provinces;

    public $provinces_ids;

    public $new_holder_phone;

    public $new_holder_gender_id;

    public $new_holder_birthdate;

    public $new_holder_citizenship_id;

    public $new_holder_country_id;

    public $new_holder_address;

    public $new_holder_percentage_shareholding;

    public $show_new_holder_beneficiary_name = false;

    public $new_holder_trading_on_behalf;

    public $new_holder_beneficiary_name;

    public $new_holder_politically_person;

    public $show_new_holder_political_position;

    public $show_new_holder_politically_exposed_confirm = false;

    public $new_holder_political_position;

    public $new_holder_politically_exposed_confirm;

    public $new_holder_citizenship_confirmed_at;

    public $new_holder_documents = [];

    public $new_holder_documents_container = [];

    public $is_edit_holder;

    public $new_holder_subsidiary_name;

    public $new_holder_province_id;

    public $new_holder_equity;

    public $new_holder_city;

    public $new_holder_occupation;

    public $new_holder_identification;

    public $new_holder_issue_date;

    public $new_holder_expiry_date;

    public $work_in_public_sector;

    public $politically_exposed_confirm;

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

    public $holder_extra;

    public $edit_holder_subsidiary_name;

    public $edit_holer_province_id;

    public $edit_holer_city;

    public $edit_holer_equity;

    public $edit_holer_occupation;

    public $edit_holer_identification;

    public $edit_holer_issue_date;

    public $edit_holer_expiry_date;

    public $edit_holer_work_in_public;

    public $edit_holder_documents = [];

    public $company_holders_owners;

    public $show_holder_docs_section = false;

    public $jo_holder_docs = false;

    // Manager variables
    public $new_manager_name;

    public $new_manager_occupation;

    public $new_manager_email;

    public $new_manager_post_code;

    public $new_manager_phone;

    public $new_manager_nationality_id;

    public $new_manager_identification;

    public $new_manager_issue_date;

    public $new_manager_expiry_date;

    public $is_edit_manager;

    public $manager;

    public $manager_id;

    public $company_managers = [];

    public $new_manager_documents = [];

    public $new_manager_documents_container = [];

    public $show_manager_docs_section = false;

    public $jo_manager_docs = false;

    // signatory variables
    public $new_signatory_name;

    public $new_signatory_occupation;

    public $new_signatory_email;

    public $new_signatory_post_code;

    public $new_signatory_phone;

    public $new_signatory_nationality_id;

    public $new_signatory_identification;

    public $new_signatory_issue_date;

    public $new_signatory_expiry_date;

    public $is_edit_signatory;

    public $signatory;

    public $signatory_id;

    public $company_signatories = [];

    public $new_signatory_documents = [];

    public $new_signatory_documents_container = [];

    public $show_signatory_docs_section = false;

    public $jo_signatory_docs = false;

    // individual variables
    public $new_individual_name;

    public $new_individual_occupation;

    public $new_individual_email;

    public $new_individual_post_code;

    public $new_individual_phone;

    public $new_individual_nationality_id;

    public $new_individual_identification;

    public $new_individual_issue_date;

    public $new_individual_expiry_date;

    public $is_edit_individual;

    public $individual;

    public $individual_id;

    public $company_individuals = [];

    public $new_individual_documents = [];

    public $new_individual_documents_container = [];

    public $show_individual_docs_section = false;

    public $jo_individual_docs = false;

    // company docs
    public $show_docs_section = false;

    public $jo_parent_docs;

    public $not_jo_parent_docs;

    public $subsidiary_docs;

    // JO Parent Docs
    public $jo_parent_register_certificate;

    public $jo_parent_concern_certificate;

    public $jo_parent_incorporation_certificate;

    public $jo_parent_profession_license;

    public $jo_parent_authorized_dealers;

    // Not JO Parent Docs
    public $not_jo_parent_register_certificate;

    public $not_jo_parent_concern_certificate;

    public $good_standing_certificate;

    public $not_jo_parent_incorporation_certificate;

    public $authorized_signatories;

    // Subsidiary Docs
    public $subsidiary_register_certificate;

    public $parent_register_certificate;

    public $subsidiary_profession_license;

    public $subsidiary_authorized_dealers;

    // terms and conditions
    public $receive_calls;

    public $real_beneficiary;

    public $opened_modal = false;

    public $show_public_sector_position = false;

    public $public_sector_position;
    // public $new_holder_public_sector_position;

    public $user_public_sector_confirm;

    public $app_verification = 1;

    public $main_user_political_person;

    public $main_user_political_position;

    public $main_user_political_confirm;

    public $main_user_us_citizenship_confirm;

    public $stepsStatus = [];

    public function toggle($type)
    {
        switch ($type) {
            case 'holder':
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
                $this->new_holder_city = '';
                $this->new_holder_province_id = '';
                $this->new_holder_subsidiary_name = '';
                $this->new_holder_equity = '';
                $this->new_holder_occupation = '';
                $this->new_holder_identification = '';
                $this->new_holder_issue_date = '';
                $this->new_holder_expiry_date = '';
                $this->work_in_public_sector = '';
                $this->public_sector_position = '';
                $this->politically_exposed_confirm = '';
                $this->new_holder_documents_container = [];
                $this->new_holder_documents = [];
                $this->provinces_ids = [];
                $this->new_holder_trading_on_behalf = null;
                $this->new_holder_politically_person = null;
                $this->new_holder_citizenship_confirmed_at = false;
                $this->new_holder_beneficiary_name = '';
                $this->new_holder_political_position = '';
                $this->show_new_holder_beneficiary_name = false;
                $this->show_new_holder_political_position = false;

                break;

            case 'manager':
                $this->is_edit_manager = false;
                $this->new_manager_name = '';
                $this->new_manager_occupation = '';
                $this->new_manager_post_code = '';
                $this->new_manager_phone = '';
                $this->new_manager_email = '';
                $this->new_manager_nationality_id = '';
                $this->new_manager_identification = '';
                $this->new_manager_issue_date = '';
                $this->new_manager_expiry_date = '';
                $this->new_manager_documents_container = [];
                $this->new_manager_documents = [];

                break;

            case 'signatory':
                $this->is_edit_signatory = false;
                $this->new_signatory_name = '';
                $this->new_signatory_occupation = '';
                $this->new_signatory_post_code = '';
                $this->new_signatory_phone = '';
                $this->new_signatory_email = '';
                $this->new_signatory_nationality_id = '';
                $this->new_signatory_identification = '';
                $this->new_signatory_issue_date = '';
                $this->new_signatory_expiry_date = '';
                $this->new_signatory_documents_container = [];
                $this->new_signatory_documents = [];

                break;

            case 'individual':
                $this->is_edit_individual = false;
                $this->new_individual_name = '';
                $this->new_individual_occupation = '';
                $this->new_individual_post_code = '';
                $this->new_individual_phone = '';
                $this->new_individual_email = '';
                $this->new_individual_nationality_id = '';
                $this->new_individual_identification = '';
                $this->new_individual_issue_date = '';
                $this->new_individual_expiry_date = '';
                $this->new_individual_documents_container = [];
                $this->new_individual_documents = [];

                break;
        }

        $this->dispatch('openModal', data: $type);
        $this->dispatch('closeModal');
    }

    public function deleteToggle($id, $type)
    {
        if ($type == 'manager') {
            $this->manager_id = $id;
        } elseif ($type == 'holder') {
            $this->holder_id = $id;
        } elseif ($type == 'signatory') {
            $this->signatory_id = $id;
        } elseif ($type == 'individual') {
            $this->individual_id = $id;
        }

        $this->dispatch('openDeleteModal', data: $type);
    }

    // handle add new user popup
    public function addNewUser($type)
    {
        switch ($type) {
            case 'holder':
                $after_6_months = Carbon::parse($this->new_holder_issue_date)->addMonths(6);
                $this->validate([
                    'new_holder_name' => 'required|string|max:191',
                    'new_holder_gender_id' => 'required|numeric|exists:genders,id,deleted_at,NULL',
                    'new_holder_birthdate' => 'required|date|max:191|',
                    'new_holder_country_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_holder_address' => 'required|string|max:191',
                    'new_holder_citizenship_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_holder_post_code' => 'required|numeric',
                    'new_holder_phone' => 'required|numeric|min:12',
                    'new_holder_percentage_shareholding' => 'required|numeric',
                    'new_holder_city' => 'required|string',
                    'new_holder_province_id' => 'required|numeric',
                    'new_holder_equity' => 'nullable|' . Rule::requiredIf(!$this->is_parent),
                    'new_holder_subsidiary_name' => 'nullable|' . Rule::requiredIf(!$this->is_parent),
                    'new_holder_occupation' => 'required|string',
                    'new_holder_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_holder_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_holder_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'politically_exposed_confirm' => Rule::when($this->work_in_public_sector == '0', 'required|in:1'),
                    // 'new_holder_public_sector_position' => Rule::requiredIf(function () {
                    //     return $this->work_in_public_sector;
                    // }),
                    'new_holder_trading_on_behalf' => 'required',
                    'new_holder_beneficiary_name' => 'nullable|' . Rule::requiredIf($this->new_holder_trading_on_behalf == '1'),
                    'new_holder_politically_person' => 'required',
                    'new_holder_citizenship_confirmed_at' => 'required|in:1',
                    'new_holder_political_position' => 'nullable|' . Rule::requiredIf($this->new_holder_politically_person == '1'),
                    'new_holder_politically_exposed_confirm' => Rule::when($this->new_holder_politically_person == '0', 'required|in:1'),
                    'new_holder_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_holders_owners,email,NULL,id,deleted_at,NULL',
                    'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->jordan),
                    'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->jordan),
                    'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id != $this->jordan),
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

                $companyHolderExtra = [
                    'company_holders_owners_id' => $user_holder->id,
                    'subsidiary_name' => $this->new_holder_subsidiary_name ?? null,
                    'equity' => $this->new_holder_equity ?? null,
                    'city' => $this->new_holder_city,
                    'province_id' => $this->new_holder_province_id,
                    'occupation' => $this->new_holder_occupation,
                    'identification' => $this->new_holder_identification,
                    'issue_date' => $this->new_holder_issue_date,
                    'expiry_date' => $this->new_holder_expiry_date,
                    'trading_on_behalf' => $this->new_holder_trading_on_behalf,
                    'real_beneficiary_name' => $this->new_holder_beneficiary_name,
                    'politically_person' => $this->new_holder_politically_person,
                    'political_position' => $this->new_holder_political_position,
                    'citizenship_confirmed_at' => $this->new_holder_citizenship_confirmed_at ? now() : null,
                ];

                CompanyHoldersOwnersExtra::query()->create($companyHolderExtra);

                foreach ($this->new_holder_documents as $type => $uploaded_file) {
                    $this->prepareUserDocument(
                        id: $user_holder->id,
                        documentable: $user_holder,
                        file: $uploaded_file,
                        type: $type,
                        path: 'user-documents',
                        modelName: CompanyHoldersOwnersDocument::class,
                        defaultName: null,
                        forgingKey: 'company_holders_owners_id',
                        isIdWiseEnabled: $this->isIdWiseEnabled,
                        returnOnlyPath: false,
                    );
                }

                //update profile strength
                Application::updateApplicationStrength('company_holders', $this->user);

                // Reload company holders with relationships to avoid lazy loading issues
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()
                    ->with(['user', 'userDocument', 'temporaryDocuments', 'country'])
                    ->get();

                break;

            case 'manager':
                $after_6_months = Carbon::parse($this->new_manager_issue_date)->addMonths(6);
                $this->validate([
                    'new_manager_name' => 'required|string|max:191',
                    'new_manager_occupation' => 'required|string',
                    'new_manager_post_code' => 'required|numeric',
                    'new_manager_phone' => 'required|numeric|min:12',
                    'new_manager_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_managers,email,NULL,id,deleted_at,NULL',
                    'new_manager_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_manager_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_manager_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_manager_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_manager_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id == $this->jordan),
                    'new_manager_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id == $this->jordan),
                    'new_manager_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id != $this->jordan),
                    'new_manager_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                ]);

                $companyManager = [
                    'company_id' => $this->user->application->company()->first()->id,
                    'name' => $this->new_manager_name,
                    'occupation' => $this->new_manager_occupation,
                    'email' => $this->new_manager_email,
                    'phone' => $this->new_manager_post_code . '-' . $this->new_manager_phone,
                    'nationality_id' => $this->new_manager_nationality_id,
                    'identification' => $this->new_manager_identification,
                    'issue_date' => $this->new_manager_issue_date,
                    'expiry_date' => $this->new_manager_expiry_date,
                ];

                $user_manager = CompanyManager::create($companyManager);

                foreach ($this->new_manager_documents as $type => $uploaded_file) {
                    $this->prepareUserDocument(
                        id: $user_manager->id,
                        documentable: $user_manager,
                        file: $uploaded_file,
                        type: $type,
                        path: 'manager-documents',
                        modelName: CompanyManagerDocument::class,
                        defaultName: null,
                        forgingKey: 'company_manager_id',
                        isIdWiseEnabled: $this->isIdWiseEnabled,
                        returnOnlyPath: false,
                    );
                }
                //update profile strength
                Application::updateApplicationStrength('company_managers', $this->user);

                $this->company_managers[] = $user_manager;

                break;

            case 'signatory':
                $after_6_months = Carbon::parse($this->new_signatory_issue_date)->addMonths(6);
                $this->validate([
                    'new_signatory_name' => 'required|string|max:191',
                    'new_signatory_occupation' => 'required|string',
                    'new_signatory_post_code' => 'required|numeric',
                    'new_signatory_phone' => 'required|numeric|min:12',
                    'new_signatory_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_authorized_signatories,email,NULL,id,deleted_at,NULL',
                    'new_signatory_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_signatory_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_signatory_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_signatory_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_signatory_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id == $this->jordan),
                    'new_signatory_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id == $this->jordan),
                    'new_signatory_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id != $this->jordan),
                    'new_signatory_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                    'new_signatory_documents.signatory_authorization' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                ]);

                $companySignatory = [
                    'company_id' => $this->user->application->company()->first()->id,
                    'name' => $this->new_signatory_name,
                    'occupation' => $this->new_signatory_occupation,
                    'email' => $this->new_signatory_email,
                    'phone' => $this->new_signatory_post_code . '-' . $this->new_signatory_phone,
                    'nationality_id' => $this->new_signatory_nationality_id,
                    'identification' => $this->new_signatory_identification,
                    'issue_date' => $this->new_signatory_issue_date,
                    'expiry_date' => $this->new_signatory_expiry_date,
                ];

                $user_signatory = CompanyAuthorizedSignatory::create($companySignatory);

                foreach ($this->new_signatory_documents as $type => $uploaded_file) {
                    $this->prepareUserDocument(
                        id: $user_signatory->id,
                        documentable: $user_signatory,
                        file: $uploaded_file,
                        type: $type,
                        path: 'signatory-documents',
                        modelName: CompanyAuthorizedSignatoryDocument::class,
                        defaultName: null,
                        forgingKey: 'company_authorized_signatory_id',
                        isIdWiseEnabled: $this->isIdWiseEnabled,
                        returnOnlyPath: false,
                    );
                }

                if ($user_signatory) {
                    //update profile strength
                    Application::updateApplicationStrength('company_signatories', $this->user);
                }

                $this->company_signatories[] = $user_signatory;

                break;

            case 'individual':
                $after_6_months = Carbon::parse($this->new_individual_issue_date)->addMonths(6);
                $this->validate([
                    'new_individual_name' => 'required|string|max:191',
                    'new_individual_occupation' => 'required|string',
                    'new_individual_post_code' => 'required|numeric',
                    'new_individual_phone' => 'required|numeric|min:12',
                    'new_individual_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_authorized_individuals,email,NULL,id,deleted_at,NULL',
                    'new_individual_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_individual_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_individual_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_individual_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_individual_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id == $this->jordan),
                    'new_individual_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id == $this->jordan),
                    'new_individual_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id != $this->jordan),
                    'new_individual_documents.utility_bill' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                    'new_individual_documents.individual_authorization' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',

                ]);

                $companyIndividual = [
                    'company_id' => $this->user->application->company()->first()->id,
                    'name' => $this->new_individual_name,
                    'occupation' => $this->new_individual_occupation,
                    'email' => $this->new_individual_email,
                    'phone' => $this->new_individual_post_code . '-' . $this->new_individual_phone,
                    'nationality_id' => $this->new_individual_nationality_id,
                    'identification' => $this->new_individual_identification,
                    'issue_date' => $this->new_individual_issue_date,
                    'expiry_date' => $this->new_individual_expiry_date,
                ];

                $user_individual = CompanyAuthorizedIndividual::query()->create($companyIndividual);

                foreach ($this->new_individual_documents as $type => $uploaded_file) {
                    $this->prepareUserDocument(
                        id: $user_individual->id,
                        documentable: $user_individual,
                        file: $uploaded_file,
                        type: $type,
                        path: 'individual-documents',
                        modelName: CompanyAuthorizedIndividualDocument::class,
                        defaultName: null,
                        forgingKey: 'company_authorized_individual_id',
                        isIdWiseEnabled: $this->isIdWiseEnabled,
                        returnOnlyPath: false,
                    );
                }

                //update profile strength
                Application::updateApplicationStrength('company_individuals', $this->user);

                $this->company_individuals[] = $user_individual;

                break;
        }

        $this->dispatch('closeModal');
    }

    public function editUser($id, $type)
    {
        switch ($type) {
            case 'holder':
                $this->holder = CompanyHoldersOwners::with('userDocument')->find($id);
                $this->extra_holder = CompanyHoldersOwnersExtra::query()->where('company_holders_owners_id', $id)->first();

                $this->is_edit_holder = true;
                $this->is_edit_holder_extra = true;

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
                    $this->new_holder_subsidiary_name = $this->extra_holder->subsidiary_name ?? null;
                    $this->new_holder_province_id = $this->extra_holder->province_id;
                    $this->new_holder_equity = $this->extra_holder->equity ?? null;
                    $this->new_holder_city = $this->extra_holder->city;
                    $this->new_holder_occupation = $this->extra_holder->occupation;
                    $this->new_holder_identification = $this->extra_holder->identification;
                    $this->new_holder_issue_date = $this->extra_holder->issue_date;
                    $this->new_holder_expiry_date = $this->extra_holder->expiry_date;
                    $this->work_in_public_sector = $this->extra_holder->extra_work_in_public_sector;

                    $this->new_holder_documents_container = $this->holder->userDocument()->pluck('path', 'type')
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

                        if (count($this->new_holder_documents_container) > 0 && $this->isDocumentsDirty) {
                            $this->isDocumentsDirty = true;
                        }
                    }

                    $this->show_holder_docs_section = true;
                    if ($this->new_holder_documents_container) {
                        if ($this->holder->citizenship_id == $this->jordan) {
                            $this->jo_holder_docs = true;
                        } else {
                            $this->jo_holder_docs = false;
                        }
                    }
                    $this->new_holder_trading_on_behalf = $this->extra_holder->trading_on_behalf;
                    $this->new_holder_beneficiary_name = $this->extra_holder->real_beneficiary_name;
                    $this->new_holder_politically_person = $this->extra_holder->politically_person;
                    $this->new_holder_political_position = $this->extra_holder->political_position;
                    $this->new_holder_citizenship_confirmed_at = (bool) $this->extra_holder->citizenship_confirmed_at;
                    $this->show_new_holder_beneficiary_name = $this->new_holder_trading_on_behalf;
                    $this->show_new_holder_political_position = $this->new_holder_political_position;

                    if ($this->new_holder_politically_person == '0') {
                        $this->show_new_holder_politically_exposed_confirm = true;
                        $this->new_holder_politically_exposed_confirm = 1;
                    }

                    $this->dispatch('openModal', data: $type);
                }

                break;

            case 'manager':
                $this->manager = CompanyManager::with('managerDocument', 'country')->find($id);
                $this->is_edit_manager = true;
                $this->new_manager_name = $this->manager->name;
                $this->new_manager_email = $this->manager->email;
                $this->new_manager_post_code = explode('-', $this->manager->phone)[0];
                $this->new_manager_phone = explode('-', $this->manager->phone)[1];
                $this->new_manager_nationality_id = $this->manager->nationality_id;
                $this->new_manager_identification = $this->manager->identification;
                $this->new_manager_occupation = $this->manager->occupation;
                $this->new_manager_issue_date = $this->manager->issue_date;
                $this->new_manager_expiry_date = $this->manager->expiry_date;
                $this->new_manager_documents_container = $this->manager->managerDocument->pluck('path', 'type')->toArray();

                $this->new_manager_documents_container = $this->manager->managerDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/manager-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($this->new_manager_documents_container)) {
                    $this->new_manager_documents_container = $this->manager->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();

                    if (count($this->new_manager_documents_container) > 0 && $this->isDocumentsDirty) {
                        $this->isDocumentsDirty = true;
                    }
                }

                $this->show_manager_docs_section = true;

                if ($this->new_manager_documents_container) {
                    if ($this->manager->nationality_id == $this->jordan) {
                        $this->jo_manager_docs = true;
                    } else {
                        $this->jo_manager_docs = false;
                    }
                }
                $this->dispatch('openModal', data: $type);

                break;
            case 'signatory':
                $this->signatory = CompanyAuthorizedSignatory::with('signatoryDocument', 'country')->find($id);
                $this->is_edit_signatory = true;
                $this->new_signatory_name = $this->signatory->name;
                $this->new_signatory_email = $this->signatory->email;
                $this->new_signatory_post_code = explode('-', $this->signatory->phone)[0];
                $this->new_signatory_phone = explode('-', $this->signatory->phone)[1];
                $this->new_signatory_nationality_id = $this->signatory->nationality_id;
                $this->new_signatory_identification = $this->signatory->identification;
                $this->new_signatory_occupation = $this->signatory->occupation;
                $this->new_signatory_issue_date = $this->signatory->issue_date;
                $this->new_signatory_expiry_date = $this->signatory->expiry_date;
                $this->new_signatory_documents_container = $this->signatory->signatoryDocument->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/signatory-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($this->new_signatory_documents_container)) {
                    $this->new_signatory_documents_container = $this->signatory->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();

                    if (count($this->new_signatory_documents_container) > 0 && $this->isDocumentsDirty) {
                        $this->isDocumentsDirty = true;
                    }
                }

                $this->show_signatory_docs_section = true;

                if ($this->new_signatory_documents_container) {
                    if ($this->signatory->nationality_id == $this->jordan) {
                        $this->jo_signatory_docs = true;
                    } else {
                        $this->jo_signatory_docs = false;
                    }
                }
                $this->dispatch('openModal', data: $type);

                break;
            case 'individual':
                $this->individual = CompanyAuthorizedIndividual::with('individualDocument', 'country')->find($id);

                $this->is_edit_individual = true;

                $this->new_individual_name = $this->individual->name;
                $this->new_individual_email = $this->individual->email;
                $this->new_individual_post_code = explode('-', $this->individual->phone)[0];
                $this->new_individual_phone = explode('-', $this->individual->phone)[1];
                $this->new_individual_nationality_id = $this->individual->nationality_id;
                $this->new_individual_identification = $this->individual->identification;
                $this->new_individual_occupation = $this->individual->occupation;
                $this->new_individual_issue_date = $this->individual->issue_date;
                $this->new_individual_expiry_date = $this->individual->expiry_date;

                $this->new_individual_documents_container = $this->individual->individualDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/individual-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($this->new_individual_documents_container)) {
                    $this->new_individual_documents_container = $this->individual->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();

                    if (count($this->new_individual_documents_container) > 0 && $this->isDocumentsDirty) {
                        $this->isDocumentsDirty = true;
                    }
                }

                $this->show_individual_docs_section = true;
                if ($this->new_individual_documents_container) {
                    if ($this->individual->nationality_id == $this->jordan) {
                        $this->jo_individual_docs = true;
                    } else {
                        $this->jo_individual_docs = false;
                    }
                }
                $this->dispatch('openModal', data: $type);

                break;
        }
    }

    public function updateUser($type)
    {
        switch ($type) {
            case 'holder':

                $after_6_months = Carbon::parse($this->new_holder_issue_date)->addMonths(6);

                $validateDocs = $this->holder->userDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/user-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($validateDocs)) {
                    $validateDocs = $this->holder->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();
                }

                $validateDocs = is_array($validateDocs) ? $validateDocs : [];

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
                    'new_holder_city' => 'required|string',
                    'new_holder_province_id' => 'required|numeric',
                    'new_holder_occupation' => 'required|string',
                    'new_holder_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_holder_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_holder_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    // 'new_holder_public_sector_position' =>  Rule::requiredIf(function () {
                    //     return $this->work_in_public_sector;
                    // }),
                    'new_holder_trading_on_behalf' => 'required',
                    'new_holder_beneficiary_name' => 'nullable|' . Rule::requiredIf($this->new_holder_trading_on_behalf == '1'),
                    'new_holder_politically_person' => 'required',
                    'new_holder_political_position' => 'nullable|' . Rule::requiredIf($this->new_holder_politically_person == '1'),
                    'new_holder_politically_exposed_confirm' => Rule::when($this->new_holder_politically_person == '0', 'required|in:1'),
                    'new_holder_citizenship_confirmed_at' => 'required|in:1',
                    'new_holder_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->jordan && !array_key_exists('id_card_1', $validateDocs)),
                    'new_holder_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id == $this->jordan && !array_key_exists('id_card_2', $validateDocs)),
                    'new_holder_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_holder_citizenship_id != $this->jordan && !array_key_exists('passport', $validateDocs)),
                    'new_holder_documents.back_of_the_proof_of_identification_holders' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                    'new_holder_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('utility_bill', $validateDocs)),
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

                $this->extra_holder = CompanyHoldersOwnersExtra::findOrFail($this->holder->companyHoldersOwnersExtra->id);

                $this->extra_holder->subsidiary_name = $this->new_holder_subsidiary_name ?? null;
                $this->extra_holder->province_id = $this->new_holder_province_id;
                $this->extra_holder->equity = $this->new_holder_equity ?? null;
                $this->extra_holder->city = $this->new_holder_city;
                $this->extra_holder->occupation = $this->new_holder_occupation;
                $this->extra_holder->identification = $this->new_holder_identification;
                $this->extra_holder->issue_date = $this->new_holder_issue_date;
                $this->extra_holder->expiry_date = $this->new_holder_expiry_date;
                $this->extra_holder->trading_on_behalf = $this->new_holder_trading_on_behalf;
                $this->extra_holder->real_beneficiary_name = $this->new_holder_beneficiary_name;
                $this->extra_holder->politically_person = $this->new_holder_politically_person;
                $this->extra_holder->political_position = $this->new_holder_political_position;
                $this->extra_holder->citizenship_confirmed_at = $this->new_holder_citizenship_confirmed_at ? now() : null;

                $this->extra_holder->save();

                if ($this->new_holder_documents) {
                    foreach ($this->new_holder_documents as $type => $uploaded_file) {
                        $this->prepareUserDocument(
                            id: $this->holder->id,
                            documentable: $this->holder,
                            file: $uploaded_file,
                            type: $type,
                            path: 'user-documents',
                            modelName: CompanyHoldersOwnersDocument::class,
                            defaultName: null,
                            forgingKey: 'company_holders_owners_id',
                            isIdWiseEnabled: $this->isIdWiseEnabled,
                            returnOnlyPath: false
                        );
                    }
                }

                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with([
                    'user',
                    'userDocument',
                    'user.country',
                    'country'
                ])->get();

                break;

            case 'manager':

                $validateDocs = $this->manager->managerDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/manager-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($validateDocs)) {
                    $validateDocs = $this->manager->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();
                }

                $validateDocs = is_array($validateDocs) ? $validateDocs : [];

                $after_6_months = Carbon::parse($this->new_manager_issue_date)->addMonths(6);
                $this->manager_documents = $this->manager->managerDocument->pluck('path', 'type')->toArray();

                $this->validate([
                    'new_manager_name' => 'required|string|max:191',
                    'new_manager_occupation' => 'required|string',
                    'new_manager_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_manager_post_code' => 'required|numeric',
                    'new_manager_phone' => 'required|numeric|min:12',
                    'new_manager_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_managers,email,' . $this->manager->id . ',id,deleted_at,NULL',
                    'new_manager_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_manager_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_manager_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_manager_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id == $this->jordan && !array_key_exists('id_card_1', $validateDocs)),
                    'new_manager_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id == $this->jordan && !array_key_exists('id_card_2', $validateDocs)),
                    'new_manager_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_manager_nationality_id != $this->jordan && !array_key_exists('passport', $validateDocs)),
                    'new_manager_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('utility_bill', $validateDocs)),
                ]);

                $this->manager->name = $this->new_manager_name;
                $this->manager->email = $this->new_manager_email;
                $this->manager->phone = $this->new_manager_post_code . '-' . $this->new_manager_phone;
                $this->manager->occupation = $this->new_manager_occupation;
                $this->manager->nationality_id = $this->new_manager_nationality_id;
                $this->manager->identification = $this->new_manager_identification;
                $this->manager->issue_date = $this->new_manager_issue_date;
                $this->manager->expiry_date = $this->new_manager_expiry_date;
                $this->manager->save();

                if ($this->new_manager_documents) {
                    foreach ($this->new_manager_documents as $type => $uploaded_file) {
                        $this->prepareUserDocument(
                            id: $this->manager->id,
                            documentable: $this->manager,
                            file: $uploaded_file,
                            type: $type,
                            path: 'manager-documents',
                            modelName: CompanyManagerDocument::class,
                            defaultName: null,
                            forgingKey: 'company_manager_id',
                            isIdWiseEnabled: $this->isIdWiseEnabled,
                            returnOnlyPath: false,
                        );
                    }
                }
                $this->company_managers = $this->user->application->company->companyManagers()->with('managerDocument', 'country')->get();

                break;

            case 'signatory':
                $after_6_months = Carbon::parse($this->new_signatory_issue_date)->addMonths(6);
                $this->signatory_documents = $this->signatory->signatoryDocument->pluck('path', 'type')->toArray();

                $validateDocs = $this->signatory->signatoryDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/signatory-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($validateDocs)) {
                    $validateDocs = $this->signatory->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();
                }

                $validateDocs = is_array($validateDocs) ? $validateDocs : [];

                $this->validate([
                    'new_signatory_name' => 'required|string|max:191',
                    'new_signatory_occupation' => 'required|string',
                    'new_signatory_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_signatory_post_code' => 'required|numeric',
                    'new_signatory_phone' => 'required|numeric|min:12',
                    'new_signatory_email' => 'required|unique:company_managers,email,' . $this->signatory->id . ',id,deleted_at,NULL',
                    'new_signatory_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_signatory_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_signatory_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_signatory_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id == $this->jordan && !array_key_exists('id_card_1', $validateDocs)),
                    'new_signatory_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id == $this->jordan && !array_key_exists('id_card_2', $validateDocs)),
                    'new_signatory_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_signatory_nationality_id != $this->jordan && !array_key_exists('passport', $validateDocs)),
                    'new_signatory_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('utility_bill', $validateDocs)),
                    'new_signatory_documents.signatory_authorization' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('signatory_authorization', $validateDocs)),
                ]);

                $this->signatory->name = $this->new_signatory_name;
                $this->signatory->email = $this->new_signatory_email;
                $this->signatory->phone = $this->new_signatory_post_code . '-' . $this->new_signatory_phone;
                $this->signatory->occupation = $this->new_signatory_occupation;
                $this->signatory->nationality_id = $this->new_signatory_nationality_id;
                $this->signatory->identification = $this->new_signatory_identification;
                $this->signatory->issue_date = $this->new_signatory_issue_date;
                $this->signatory->expiry_date = $this->new_signatory_expiry_date;
                $this->signatory->save();

                if ($this->new_signatory_documents) {
                    foreach ($this->new_signatory_documents as $type => $uploaded_file) {
                        $this->prepareUserDocument(
                            id: $this->signatory->id,
                            documentable: $this->signatory,
                            file: $uploaded_file,
                            type: $type,
                            path: 'signatory-documents',
                            modelName: CompanyAuthorizedSignatoryDocument::class,
                            defaultName: null,
                            forgingKey: 'company_authorized_signatory_id',
                            isIdWiseEnabled: $this->isIdWiseEnabled,
                            returnOnlyPath: false,
                        );
                    }
                }
                $this->company_signatories = $this->user->application->company->companySignatories()->with('signatoryDocument')->get();

                break;

            case 'individual':

                $validateDocs = $this->individual->individualDocument()->pluck('path', 'type')
                    ->map(fn ($value, $key) => [
                        'path' => asset('/storage/individual-documents/' . $value),
                        'file_name' => $value,
                    ])->toArray();

                if (blank($validateDocs)) {
                    $validateDocs = $this->individual->temporaryDocuments()->pluck('path', 'type')
                        ->map(fn ($value, $key) => [
                            'path' => asset('/storage/temp-user-documents/' . $value),
                            'file_name' => $value,
                        ])->toArray();
                }

                $validateDocs = is_array($validateDocs) ? $validateDocs : [];

                $after_6_months = Carbon::parse($this->new_individual_issue_date)->addMonths(6);
                $this->individual_documents = $this->individual->individualDocument->pluck('path', 'type')->toArray();

                $this->validate([
                    'new_individual_name' => 'required|string|max:191',
                    'new_individual_occupation' => 'required|string',
                    'new_individual_nationality_id' => 'required|numeric|exists:countries,id,deleted_at,NULL',
                    'new_individual_post_code' => 'required|numeric',
                    'new_individual_phone' => 'required|numeric|min:12',
                    'new_individual_email' => 'required|max:191|email:rfc,spoof,filter|unique:company_authorized_individuals,email,' . $this->individual->id . ',id,deleted_at,NULL',
                    'new_individual_identification' => 'required|string|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/',
                    'new_individual_issue_date' => 'required|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                    'new_individual_expiry_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d'),
                    'new_individual_documents.id_card_1' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id == $this->jordan && !array_key_exists('id_card_1', $validateDocs)),
                    'new_individual_documents.id_card_2' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id == $this->jordan && !array_key_exists('id_card_2', $validateDocs)),
                    'new_individual_documents.passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->new_individual_nationality_id != $this->jordan && !array_key_exists('passport', $validateDocs)),
                    'new_individual_documents.utility_bill' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('utility_bill', $validateDocs)),
                    'new_individual_documents.individual_authorization' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf(!array_key_exists('individual_authorization', $validateDocs)),

                ]);

                $this->individual->name = $this->new_individual_name;
                $this->individual->email = $this->new_individual_email;
                $this->individual->phone = $this->new_individual_post_code . '-' . $this->new_individual_phone;
                $this->individual->occupation = $this->new_individual_occupation;
                $this->individual->nationality_id = $this->new_individual_nationality_id;
                $this->individual->identification = $this->new_individual_identification;
                $this->individual->issue_date = $this->new_individual_issue_date;
                $this->individual->expiry_date = $this->new_individual_expiry_date;
                $this->individual->save();

                if ($this->new_individual_documents) {
                    foreach ($this->new_individual_documents as $type => $uploaded_file) {
                        $this->prepareUserDocument(
                            id: $this->individual->id,
                            documentable: $this->individual,
                            file: $uploaded_file,
                            type: $type,
                            path: 'individual-documents',
                            modelName: CompanyAuthorizedIndividualDocument::class,
                            defaultName: null,
                            forgingKey: 'company_authorized_individual_id',
                            isIdWiseEnabled: $this->isIdWiseEnabled,
                            returnOnlyPath: false,
                        );
                    }
                }
                $this->company_individuals = $this->user->application->company->companyIndividuals()->with('individualDocument')->get();

                break;
        }

        $this->dispatch('closeModal');
    }

    public function deleteUser($type)
    {
        switch ($type) {
            case 'holder':
                $companyHolder = CompanyHoldersOwners::query()->where('id', $this->holder_id)->where('company_id', $this->user->application->company->id)->first();
                $extraHolder = CompanyHoldersOwnersExtra::query()->where('company_holders_owners_id', $companyHolder->id)->first();
                $companyHolder->delete();
                $extraHolder->delete();

                $this->company_holders_owners = $this->company_holders_owners->filter(function ($value) {
                    return $value->id != $this->holder_id;
                });

                break;

            case 'manager':
                $companyManager = CompanyManager::query()->where('id', $this->manager_id)->where('company_id', $this->user->application->company->id)->first();
                $companyManager->delete();

                $this->company_managers = $this->company_managers->filter(function ($value) {
                    return $value->id != $this->manager_id;
                });

                break;

            case 'signatory':
                $companySignatory = CompanyAuthorizedSignatory::query()->where('id', $this->signatory_id)->where('company_id', $this->user->application->company->id)->first();
                $companySignatory->delete();

                $this->company_signatories = $this->company_signatories->filter(function ($value) {
                    return $value->id != $this->signatory_id;
                });

                break;

            case 'individual':
                $companyIndividual = CompanyAuthorizedIndividual::query()->where('id', $this->individual_id)->where('company_id', $this->user->application->company->id)->first();
                $companyIndividual->delete();

                $this->company_individuals = $this->company_individuals->filter(function ($value) {
                    return $value->id != $this->individual_id;
                });

                break;
        }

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
            if ($this->user->citizenship_id == $this->jordan) {
                $this->jo_contact_docs = true;
            } else {
                $this->jo_contact_docs = false;
            }

            if ($user->phone) {
                $phone = explode('-', (string) $user->phone);
                $this->post_code = $phone[0] ?? '';
                $this->phone_number = $phone[1] ?? '';
            }

            $user_extra = UserExtra::firstOrNew(['user_id' => $user->id]);

            $this->shareholding_percentage = $user->companyHolder->percentage_shareholding ?? '';
            $this->province_id = $user->companyHolder->companyHoldersOwnersExtra->province_id ?? '';
            $this->occupation = $user->companyHolder->companyHoldersOwnersExtra->occupation ?? '';
            $this->subsidiary_name = $user->companyHolder->companyHoldersOwnersExtra->subsidiary_name ?? '';
            $this->equity = $user->companyHolder->companyHoldersOwnersExtra->equity ?? '';
            $this->identification = $user->companyHolder->companyHoldersOwnersExtra->identification ?? '';
            $this->issue_date = $user->companyHolder->companyHoldersOwnersExtra->issue_date ?? null;
            $this->expiry_date = $user->companyHolder->companyHoldersOwnersExtra->expiry_date ?? null;

            if ($user->userExtra?->politically_person == '0') {
                $this->main_user_political_person = '0';
            } else {
                $this->main_user_political_person = $user->userExtra?->politically_person;
            }

            $this->main_user_political_position = $user_extra->political_position;
            $this->main_user_political_confirm = $user_extra->public_sector_confirm ? true : false;
            $this->main_user_us_citizenship_confirm = $user_extra->citizenship_confirmed_at ? true : false;
            $this->user_public_sector_confirm = isset($user_extra->public_sector_confirm);
            $this->user_as_holder = $user->companyHolder ? true : false;
            $this->show_user_as_holder_fields = $user->companyHolder ? true : false;

            $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;
            if ($this->user->can('access-corporate-account')) {
                $this->company_holders_owners = $this->user->application->company->companyHoldersOwners()->with(['user', 'userDocument', 'temporaryDocuments', 'country'])->get();
                $this->company_managers = $this->user->application->company->companyManagers()->with(['managerDocument', 'temporaryDocuments'])->get();
                $this->company_signatories = $this->user->application->company->companySignatories()->with(['signatoryDocument', 'temporaryDocuments'])->get();
                $this->company_individuals = $this->user->application->company->companyIndividuals()->with(['individualDocument', 'temporaryDocuments'])->get();
            }

            if ($this->user->can('access-affiliate-account')) {
                $this->affiliate_company = $user->userExtra->company ?? null;
                $this->affiliate_website = $user->userExtra->website ?? null;
                $this->affiliate_additional_info = $user->userExtra->additional_info ?? null;
            }
            $this->form = 'profile_information';
        }

        if ($this->form == 'company_profile' || $this->form == 'documents_corporate_jsc' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $company_extras = $this->user->application->company->companyExtra()->first();
            $this->company_types = CompanyType::getCompanyTypes();
            $this->company_sectors = BusinessSector::getBusinessSectors();
            $this->company_type_other_id = $this->company_types->where('key', 'other')->value('id');
            $this->company_sector_other_id = $this->company_sectors->where('name', 'Other')->value('id');
            $this->company_name = $company_details->company_name;
            $this->company_type = $company_details->company_type;
            $this->company_type_id = $company_details->company_type_id;
            $this->registered_address = $company_details->registered_address;

            $this->public_private_company = $this->user->application->company?->companyType?->GetPublicPrivate() ?? [];

            if (in_array($this->company_type_id, $this->public_private_company)) {
                $this->public_private_type = true;
            } else {
                $this->public_private_type = false;
            }

            if ($company_details) {
                $this->show_address_fields = true;
            }

            // Add Company Extra Data
            if ($company_extras) {
                $this->company_id = $company_extras->company_id;
                $this->company_trade_name = $company_extras->company_trade_name;
                $this->is_parent = $company_extras->is_parent;
                $this->company_sector_id = $company_extras->company_sector_id;
                $this->company_sector = $company_extras->company_sector;

                if ($company_extras->nationality_id) {
                    $this->show_nationality_field = true;
                    $this->nationality_id = $company_extras->nationality_id;
                }

                if ($company_extras->company_national_number) {
                    $this->show_jo_nationality_fields = true;
                    $this->company_national_number = $company_extras->company_national_number;
                }

                if ($company_extras->parent_registration_number) {
                    $this->show_parent_registration_fields = true;
                    $this->parent_registration_number = $company_extras->parent_registration_number;
                }

                if ($company_extras->parent_registration_date) {
                    $this->show_parent_registration_fields = true;
                    $this->parent_registration_date = $company_extras->parent_registration_date;
                }

                $this->show_registration_fields = true;
                $this->company_national_number = $company_extras->company_national_number;
                $this->registration_authority = $company_extras->registration_authority;
                $this->parent_registration_number = $company_extras->parent_registration_number;
                $this->parent_registration_date = $company_extras->parent_registration_date;
                $this->is_operating_subsidiary = $company_extras->is_operating_subsidiary;
                $this->registration_number = $company_extras->registration_number;
                $this->registration_date = $company_extras->registration_date;
                $this->main_operation_address = $company_extras->main_operation_address;
                $this->parent_address = $company_extras->parent_address;

                $this->mail_box = $company_extras->mail_box;
                $this->mail_city = $company_extras->mail_city;
                $this->postal_code = $company_extras->postal_code;
                $this->company_email = $company_extras->company_email;
                $this->website = $company_extras->website;
                $this->company_mobile = $company_extras->company_mobile;
                $this->company_telephone = $company_extras->company_telephone;
                $this->company_fax = $company_extras->company_fax;

                $this->profession_license_number = $company_extras->profession_license_number;
                $this->profession_license_issue_date = $company_extras->profession_license_issue_date;
                $this->profession_license_expiry_date = $company_extras->profession_license_expiry_date;
                $this->capital = $company_extras->capital;
                $this->company_objectives = $company_extras->company_objectives;
                $this->list_in_stock_market = $company_extras->list_in_stock_market;

                if ($company_extras->list_in_stock_market) {
                    $this->show_stock_market_name = true;
                    $this->stock_market_name = $company_extras->stock_market_name;
                }

                $company = $this->user->application->company->companyExtra;
                $this->show_docs_section = true;
                if ($company->is_parent && $company->country->name == 'Jordan') {
                    $this->jo_parent_docs = true;
                    $this->not_jo_parent_docs = false;
                    $this->subsidiary_docs = false;
                } elseif ($company->is_parent && $company->country->name != 'Jordan') {
                    $this->not_jo_parent_docs = true;
                    $this->jo_parent_docs = false;
                    $this->subsidiary_docs = false;
                } elseif ($company->is_parent == 0) {
                    $this->subsidiary_docs = true;
                    $this->not_jo_parent_docs = false;
                    $this->jo_parent_docs = false;
                }
            }

            $company = $this->user->application->company;

            $this->all_company_documents = $company->companyDocuments->pluck('path', 'type')->toArray();
        }

        if ($this->form == 'company_holders_jsc' || ($this->multiSteps == false && in_array('company_holders_jsc', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_holders_owners = $company->companyHoldersOwners()->with('user', 'userDocument', 'temporaryDocuments', 'country')->get();
        }

        if ($this->form == 'company_managers' || ($this->multiSteps == false && in_array('company_managers', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_managers = $company->companyManagers()->with('country')->get();
        }

        if ($this->form == 'company_signatories' || ($this->multiSteps == false && in_array('company_signatories', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_signatories = $company->companySignatories()->with('country')->get();
        }

        if ($this->form == 'company_individuals' || ($this->multiSteps == false && in_array('company_individuals', $this->forms))) {
            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_individuals = $company->companyIndividuals()->with('country')->get();
        }

        if ($this->form == 'terms_and_conditions' || ($this->multiSteps == false && in_array('terms_and_conditions', $this->forms))) {
            $this->receive_calls = $this->user->userExtra?->receive_calls ? true : false;
            $this->real_beneficiary = (isset($this->user->userExtra?->trading_on_behalf) && $this->user->userExtra?->trading_on_behalf == '0') ? true : false;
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

            $user_extra_details = UserExtra::firstOrNew(['user_id' => $this->user->id]);
            $user_extra_details->politically_person = $this->main_user_political_person;
            $user_extra_details->political_position = $this->main_user_political_position;
            $user_extra_details->public_sector_confirm = $this->main_user_political_confirm ? now() : null;
            $user_extra_details->citizenship_confirmed_at = $this->main_user_us_citizenship_confirm ? now() : null;
            $user_extra_details->save();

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
                    $user_as_holder = CompanyHoldersOwners::updateOrCreate(['user_id' => $user->id], [
                        'percentage_shareholding' => $this->shareholding_percentage,
                        'company_id' => $user->application->company->id,
                    ]);

                    CompanyHoldersOwnersExtra::updateOrCreate(['company_holders_owners_id' => $user_as_holder->id], [
                        'occupation' => $this->occupation,
                        'identification' => $this->identification,
                        'issue_date' => empty($this->issue_date) ? null : $this->issue_date,
                        'expiry_date' => empty($this->expiry_date) ? null : $this->expiry_date,
                        // if company type not public or private
                        'subsidiary_name' => empty($this->subsidiary_name) ? null : $this->subsidiary_name,
                        'equity' => empty($this->equity) ? null : $this->equity,
                        'province_id' => empty($this->province_id) ? null : $this->province_id,
                        'city' => empty($this->city) ? null : $this->city,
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

        if (($this->multiSteps == false && in_array('documents', $this->forms)) || (in_array($this->form, ['documents', 'profile_information', 'documents-residence-indv']))) {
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
                    defaultName: 'other_document',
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
        }

        if ($this->form == 'company_profile' || ($this->multiSteps == false && in_array('company_profile', $this->forms))) {
            $company_details = $this->user->application->company()->first();
            $company_details->company_name = $this->company_name;
            $company_details->company_type = $this->company_type;
            $company_details->company_type_id = $this->company_type_id;

            $company_extras = CompanyExtra::firstOrNew(['company_id' => $this->user->application->company->id]);

            $company_extras->company_id = $this->user->application->company->id;
            $company_extras->company_trade_name = $this->company_trade_name;
            $company_extras->is_parent = $this->is_parent;
            $company_extras->nationality_id = $this->nationality_id;
            $company_extras->company_sector_id = $this->company_sector_id;
            $company_extras->company_sector = $this->company_sector;

            // if parent & JO
            $company_extras->company_national_number = $this->company_national_number;

            // if parent & NOT JO
            $company_details->country_id = $this->country_of_origin;
            $company_extras->registration_authority = $this->registration_authority;

            // if subsidiary & not american
            $company_extras->parent_registration_number = $this->parent_registration_number;
            $company_extras->parent_registration_date = $this->parent_registration_date;
            $company_extras->is_operating_subsidiary = $this->is_operating_subsidiary;

            $company_extras->registration_number = $this->registration_number;
            $company_extras->registration_date = $this->registration_date;

            // Store Address data
            $company_details->registered_address = $this->registered_address;
            $company_extras->main_operation_address = $this->main_operation_address;
            $company_extras->parent_address = $this->parent_address;

            // Store Mail Address data
            $company_extras->mail_box = $this->mail_box;
            $company_extras->mail_city = $this->mail_city;
            $company_extras->postal_code = $this->postal_code;
            $company_extras->company_email = $this->company_email;
            $company_extras->website = $this->website;
            $company_extras->company_mobile = $this->company_mobile;
            $company_extras->company_telephone = $this->company_telephone;
            $company_extras->company_fax = $this->company_fax;

            // Store Details
            $company_extras->profession_license_number = $this->profession_license_number;
            $company_extras->profession_license_issue_date = $this->profession_license_issue_date;
            $company_extras->profession_license_expiry_date = $this->profession_license_expiry_date;
            $company_extras->capital = $this->capital;
            $company_extras->company_objectives = $this->company_objectives;
            $company_extras->list_in_stock_market = $this->list_in_stock_market;
            $company_extras->stock_market_name = $this->stock_market_name;

            $company_details->save();
            $company_extras->save();
            if (isset($company_extras->company_id) && $company_extras->company_trade_name && isset($company_extras->is_parent, $company_extras->nationality_id)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_profile', $this->user);
            }
        }

        if ($this->form == 'documents_corporate_jsc' || ($this->multiSteps == false && in_array('documents_corporate_jsc', $this->forms))) {
            // company docs
            $docs = [];
            $company = $this->user->application->company;
            $company_extras = CompanyExtra::firstOrNew(['company_id' => $company->id]);

            if ($company_extras->nationality_id == $this->jordan && $company_extras->is_parent == 1) {
                $docs = [
                    'jo_parent_register_certificate',
                    'jo_parent_concern_certificate',
                    'jo_parent_incorporation_certificate',
                    'jo_parent_profession_license',
                    'jo_parent_authorized_dealers',
                ];
            } elseif ($company_extras->nationality_id != $this->jordan && $company_extras->is_parent == 1) {
                $docs = [
                    'not_jo_parent_register_certificate',
                    'not_jo_parent_concern_certificate',
                    'good_standing_certificate',
                    'not_jo_parent_incorporation_certificate',
                    'authorized_signatories',
                ];
            } elseif ($company_extras->is_parent == 0) {
                $docs = [
                    'subsidiary_register_certificate',
                    'parent_register_certificate',
                    'subsidiary_profession_license',
                    'subsidiary_authorized_dealers',
                ];
            }

            foreach ($docs as $doc) {
                if ($this->$doc) {
                    $path = $this->storeFile($this->$doc, 'storage/company-documents');
                    CompanyDocument::updateOrCreate([
                        'company_id' => $company->id,
                        'type' => (string) $doc,
                    ], [
                        'path' => $path,
                    ]);

                    $this->company_documents[$doc] = $path;
                }
            }

            // check if user or admin upload all company documents

            if ($company_extras->is_parent == 1 && $company_extras->nationality_id == $this->jordan) {
                if (!array_diff_key(array_flip($docs), $this->company_documents)) {
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
                }
            } elseif ($company_extras->is_parent == 1 && $company_extras->nationality_id != $this->jordan) {
                if (!array_diff_key(array_flip($docs), $this->company_documents)) {
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
                }
            } elseif ($company_extras->is_parent == 0) {
                $optional_doc = array_search('subsidiary_profession_license', $docs);
                unset($docs[$optional_doc]);
                if (!array_diff_key(array_flip($docs), $this->company_documents)) {
                    $this->markStepCompleted();
                    Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
                }
            }
        }

        if ($this->form == 'company_holders_jsc' || ($this->multiSteps == false && in_array('company_holders_jsc', $this->forms))) {
            if (!$this->user->can('access-corporate-account')) {
                abort(403);
            }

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

        if ($this->form == 'company_managers' || ($this->multiSteps == false && in_array('company_managers', $this->forms))) {
            if (!$this->user->can('access-corporate-account')) {
                abort(403);
            }

            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_managers = $company->companyManagers()->get();
            if ($company->companyManagers()->with('user')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_managers', $this->user);
            }
        }

        if ($this->form == 'company_signatories' || ($this->multiSteps == false && in_array('company_signatories', $this->forms))) {
            if (!$this->user->can('access-corporate-account')) {
                abort(403);
            }

            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_signatories = $company->companySignatories()->get();
            if ($company->companySignatories()->with('user')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_signatories', $this->user);
            }
        }

        if ($this->form == 'company_individuals' || ($this->multiSteps == false && in_array('company_individuals', $this->forms))) {
            if (!$this->user->can('access-corporate-account')) {
                abort(403);
            }

            $company = $this->user->application->company()->first();
            $this->company = $company;
            $this->company_individuals = $company->companyIndividuals()->get();
            if ($company->companyIndividuals()->with('user')->exists()) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('company_individuals', $this->user);
            }
        }

        if ($this->form == 'terms_and_conditions' || ($this->multiSteps == false && in_array('terms_and_conditions', $this->forms))) {
            $user_extra_details = UserExtra::firstOrNew(['user_id' => $this->user->id]);
            $user_extra_details->receive_calls = $this->receive_calls ? '1' : '0';
            $user_extra_details->trading_on_behalf = $this->real_beneficiary ? '0' : '1';
            $user_extra_details->save();
            if (isset($user_extra_details->receive_calls, $user_extra_details->trading_on_behalf)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('terms_and_conditions', $this->user);
            }
        }

        UserProfileInformationUpdated::dispatch($this->user->application);
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->isIdWiseEnabled = (bool) affiliate_config_key('idwise_corporate_enabled', 'jo');

        $this->user = $user;

        if (!in_array(auth()->user()?->role?->name, Role::$client_roles)
            && (auth()->user()?->cannot('edit-manage_application')
                || (in_array(auth()->user()?->role?->name, Role::$account_manager_roles) && !$user->application->canBeEditable()))) {
            $this->app_verification = 0;
        }

        $this->user_documents = $this->user->userDocument()->pluck('path', 'type')
            ->map(fn ($value, $key) => [
                'path' => asset('/storage/user-documents/' . $value),
                'file_name' => $value,
            ])->toArray();

        if (blank($this->user_documents)) {
            $this->user_documents = $this->user->temporaryDocuments()->pluck('path', 'type')
                ->map(fn ($value, $key) => [
                    'path' => asset('/storage/temp-user-documents/' . $value),
                    'file_name' => $value,
                ])->toArray();

            if (count($this->user_documents) > 0 && $this->isDocumentsDirty) {
                $this->isDocumentsDirty = true;
            }
        }

        $this->jordan = Country::query()->where('name', 'jordan')->value('id');

        $this->company_documents = $this->user->application->company->companyDocuments()->pluck('path', 'type')->toArray();
        $this->public_private_company = $this->user->application->company?->companyType?->GetPublicPrivate() ?? [];
        $this->affiliate_website_id = $user->application?->affiliate_website_id;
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
        $this->is_public_private_company = in_array($this->user->application->company?->companyType?->id, $this->public_private_company);

        if ($this->user->country->id) {
            $this->provinces_ids = [];
            $provinces = Province::getTranslatedContent(Province::query()->where('country_id', $this->user->country->id)->orderBy('name')->get()->keyBy('name'), session('locale'));
            $this->provinces_ids = $provinces->pluck('name', 'id')->toArray();
        }

        $this->forms = [
            'profile_information',
            'company_profile',
            'company_holders_jsc',
            'company_managers',
            'company_signatories',
            'company_individuals',
            'documents_corporate_jsc',
            'terms_and_conditions',
        ];

        // push the documents to the last step
        if (in_array('documents', $this->forms)) {
            unset($this->forms[array_search('documents', $this->forms)]);
            rsort($this->forms);
            $this->forms[] = 'documents';
        }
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
            'company_holders_jsc' => 'company_holders',
            'company_managers' => 'company_managers',
            'company_signatories' => 'company_signatories',
            'company_individuals' => 'company_individuals',
            'documents_corporate_jsc' => 'documents',
            'terms_and_conditions' => 'terms_and_conditions',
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

        return view('components.kyc-corporate-profile-jsc');
    }

    public function updatedCitizinship()
    {
        $this->show_contact_docs_section = true;

        if ($this->citizenship && $this->citizenship == $this->jordan) {
            $this->jo_contact_docs = true;
        } elseif ($this->citizenship && $this->citizenship != $this->jordan) {
            $this->jo_contact_docs = false;
        }

        $this->public_private_company = $this->user->application->company?->companyType?->GetPublicPrivate() ?? [];

        if (in_array($this->company_type_id, $this->public_private_company)) {
            $this->public_private_type = true;
        } else {
            $this->public_private_type = false;
        }
    }

    public function updatedCompanyTypeId()
    {
        $this->public_private_company = $this->user->application->company?->companyType?->GetPublicPrivate() ?? [];

        if (in_array($this->company_type_id, $this->public_private_company)) {
            $this->public_private_type = true;
        } else {
            $this->public_private_type = false;
        }
    }

    public function updatedIsParent()
    {
        $this->show_docs_section = false;
        $this->show_registration_fields = false;
        $this->show_nationality_field = true;
        $this->nationality_id = null;
        $this->america_country = false;
        $this->show_jo_nationality_fields = false;
        $this->show_un_jo_nationality_fields = false;
        $this->show_parent_registration_fields = false;
        $this->show_registration_fields = false;
        $this->is_operating_subsidiary = null;
    }

    public function updatedNationalityId()
    {
        $this->show_registration_fields = true;
        $this->show_address_fields = true;
        $this->jordan_nationality = Country::query()->where('country_code', 'JO')->first();
        $this->american_nationality = Country::query()->where('country_code', 'US')->first();
        $this->show_docs_section = true;

        if ($this->is_parent) {
            if ($this->nationality_id == $this->jordan_nationality->id) {
                $this->show_jo_nationality_fields = true;
                $this->show_un_jo_nationality_fields = false;
                $this->parent_registration_number = null;
                $this->parent_registration_date = null;
                $this->is_operating_subsidiary = null;

                // company docs
                $this->jo_parent_docs = true;
                $this->not_jo_parent_docs = false;
                $this->subsidiary_docs = false;
            } else {
                $this->show_jo_nationality_fields = false;
                $this->show_un_jo_nationality_fields = true;
                $this->company_national_number = null;

                // company docs
                $this->jo_parent_docs = false;
                $this->not_jo_parent_docs = true;
                $this->subsidiary_docs = false;
            }
        } else {
            if ($this->nationality_id != $this->american_nationality->id) {
                $this->show_parent_registration_fields = true;
                $this->show_registration_fields = true;
                $this->show_address_fields = true;
            }
            // company docs
            $this->jo_parent_docs = false;
            $this->not_jo_parent_docs = false;
            $this->subsidiary_docs = true;
        }

        if ($this->nationality_id == $this->american_nationality->id) {
            $this->america_country = true;
            $this->show_jo_nationality_fields = false;
            $this->show_un_jo_nationality_fields = false;
            $this->show_registration_fields = false;
            $this->show_address_fields = false;
            $this->show_parent_registration_fields = false;
        } else {
            $this->america_country = false;
        }
    }

    public function updatedListInStockMarket()
    {
        if ($this->list_in_stock_market) {
            $this->show_stock_market_name = true;
        } else {
            $this->show_stock_market_name = false;
            $this->stock_market_name = null;
        }
    }

    public function updatedCountry()
    {
        $this->provinces_ids = [];
        $provinces = Province::getTranslatedContent(Province::query()->where('country_id', $this->country)->orderBy('name')->get(), session('locale'));
        $this->provinces_ids = $provinces->pluck('name', 'id')->toArray();
    }

    public function updatedMainUserPoliticalPerson()
    {
        if ($this->main_user_political_person == '0') {
            $this->main_user_political_position = null;
        } elseif ($this->main_user_political_person == '1') {
            $this->main_user_political_confirm = false;
        }
    }

    public function changeNationalityId($type)
    {
        switch ($type) {
            case 'holder':
                $this->new_holder_identification = null;
                // handle docs section
                $this->show_holder_docs_section = true;
                if ($this->new_holder_citizenship_id && $this->new_holder_citizenship_id == $this->jordan) {
                    $this->jo_holder_docs = true;
                } elseif ($this->new_holder_citizenship_id && $this->new_holder_citizenship_id != $this->jordan) {
                    $this->jo_holder_docs = false;
                }

                break;

            case 'manager':
                $this->new_manager_identification = null;
                $this->show_manager_docs_section = true;
                if ($this->new_manager_nationality_id && $this->new_manager_nationality_id == $this->jordan) {
                    $this->jo_manager_docs = true;
                } elseif ($this->new_manager_nationality_id && $this->new_manager_nationality_id != $this->jordan) {
                    $this->jo_manager_docs = false;
                }

                break;

            case 'signatory':
                $this->new_signatory_identification = null;

                $this->show_signatory_docs_section = true;
                if ($this->new_signatory_nationality_id && $this->new_signatory_nationality_id == $this->jordan) {
                    $this->jo_signatory_docs = true;
                } elseif ($this->new_signatory_nationality_id && $this->new_signatory_nationality_id != $this->jordan) {
                    $this->jo_signatory_docs = false;
                }

                break;

            case 'individual':
                $this->new_individual_identification = null;

                $this->show_individual_docs_section = true;
                if ($this->new_individual_nationality_id && $this->new_individual_nationality_id == $this->jordan) {
                    $this->jo_individual_docs = true;
                } elseif ($this->new_individual_nationality_id && $this->new_individual_nationality_id != $this->jordan) {
                    $this->jo_individual_docs = false;
                }

                break;
        }
    }

    public function changeCountryId($type)
    {
        switch ($type) {
            case 'holder':
                $this->new_holder_province_id = null;
                //provinces
                $this->provinces_ids = [];
                $provinces = Province::getTranslatedContent(Province::query()->where('country_id', $this->new_holder_country_id)->orderBy('name')->get(), session('locale'));
                $this->provinces_ids = $provinces->pluck('name', 'id')->toArray();

                break;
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
                'user_public_sector_confirm' => 'public_sector_confirm',
                'user_public_sector_position' => 'public_sector_position',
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

    public function updatedUserAsHolder()
    {
        if ($this->user_as_holder) {
            $this->show_user_as_holder_fields = true;
        } else {
            $this->show_user_as_holder_fields = false;
        }
    }

    public function updatedNewHolderTradingOnBehalf()
    {
        if ($this->new_holder_trading_on_behalf == '1') {
            $this->show_new_holder_beneficiary_name = true;
        } else {
            $this->show_new_holder_beneficiary_name = false;
            $this->new_holder_beneficiary_name = null;
        }
    }

    public function updatedNewHolderPoliticallyPerson()
    {
        if ($this->new_holder_politically_person == '1') {
            $this->show_new_holder_political_position = true;
            $this->show_new_holder_politically_exposed_confirm = false;
        } else {
            $this->show_new_holder_political_position = false;
            $this->new_holder_political_position = null;
            $this->show_new_holder_politically_exposed_confirm = true;
        }
    }

    private function stepRules($form)
    {
        // add 6 months to issue date for expiry data validation
        $after_6_months = Carbon::parse($this->issue_date)->addMonths(6);
        $user_as_holder = $this->user_as_holder ? true : false;
        $userPhone = $this->post_code . '-' . $this->phone_number;
        $userPhone = convert_to_e164_with_hyphen($this->phone_number, $this->post_code);

        $rules = [
            'profile_information' => [
                // user Profile
                'first_name' => 'required|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'last_name' => 'required|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'email' => 'required|max:191|email:rfc,spoof,filter|unique:users,email,' . $this->user->id . ',id,deleted_at,NULL',
                'post_code' => 'nullable|string|max:5|' . Rule::requiredIf($this->multiSteps),
                'phone_number' => ['required', 'string', 'between:8,11', new UnsignedInteger(), new UniquePhone($userPhone, $this->user->id)],
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
                // user Address
                'citizenship' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
                'country' => ['nullable', 'exists:countries,id,deleted_at,NULL'],
                'city' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'address' => 'nullable|string|max:191',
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
                'province_id' => 'nullable|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'shareholding_percentage' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'occupation' => 'nullable|string|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'identification' => 'nullable|regex:/^(?!^0+$)[a-zA-Z0-9]{3,20}$/|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'issue_date' => 'nullable|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d') . '|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'expiry_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:' . $after_6_months->format('Y-m-d') . '|' . Rule::requiredIf($this->multiSteps && $user_as_holder),
                'subsidiary_name' => 'nullable|string|' . Rule::requiredIf($this->is_public_private_company && $this->user_as_holder),
                'equity' => 'nullable|numeric|' . Rule::requiredIf($this->is_public_private_company && $this->user_as_holder),
                'politically_exposed_confirm' => 'nullable',
                'user_public_sector_confirm' => 'nullable',
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship == 109 && $this->is_user && (!array_key_exists('id_card_1', $this->user_documents) && $this->user->can('access-corporate-account'))),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship == 109 && $this->is_user && !array_key_exists('id_card_2', $this->user_documents) && $this->user->can('access-corporate-account')),
                'passport' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->citizenship != 109 && $this->is_user && !array_key_exists('passport', $this->user_documents) && $this->user->can('access-corporate-account')),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->is_user && !array_key_exists('utility_bill', $this->user_documents) && $this->user->can('access-corporate-account')),
                'back_of_the_proof_of_identification' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'other_document' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'main_user_political_person' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->main_user_political_person == '1'),
                'main_user_political_position' => 'nullable|' . Rule::requiredIf($this->multiSteps && $this->main_user_political_person == '1'),
                'main_user_political_confirm' => 'nullable',
                'main_user_us_citizenship_confirm' => 'nullable',
            ],
            'company_profile' => [
                'company_name' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'company_trade_name' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'company_type_id' => 'nullable|numeric|exists:company_types,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'company_sector_id' => 'nullable|numeric|exists:business_sectors,id,deleted_at,NULL|' . Rule::requiredIf($this->multiSteps),
                'company_type' => 'nullable|string|max:191|required_if:company_type_id,' . $this->company_type_other_id,
                'company_sector' => 'nullable|string|max:191|required_if:company_sector_id,' . $this->company_sector_other_id,
                'is_parent' => 'nullable|between:0,1|' . Rule::requiredIf($this->multiSteps),
                'nationality_id' => 'nullable|exists:countries,id,deleted_at,NULL|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_national_number' => 'nullable|numeric|unique:company_extras,company_national_number,' . $this->user->application->company->id . ',company_id,deleted_at,NULL',
                'country_of_origin' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
                'registration_authority' => 'nullable|max:191',
                'parent_registration_number' => 'nullable|' . Rule::requiredIf($this->is_parent == 0 && $this->multiSteps),
                'parent_registration_date' => 'nullable|date_format:Y-m-d|' . Rule::requiredIf($this->is_parent == 0 && $this->multiSteps),
                'is_operating_subsidiary' => 'nullable|' . Rule::requiredIf($this->is_parent == 0 && $this->multiSteps),
                'registration_number' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'registration_date' => 'nullable|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d') . '|' . Rule::requiredIf($this->multiSteps),
                'registered_address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'main_operation_address' => 'nullable|string|max:191|' . Rule::requiredIf($this->multiSteps),
                'parent_address' => 'nullable|string|max:191|' . Rule::requiredIf(function () {
                    return $this->is_parent == 0 && $this->multiSteps;
                }),
                'mail_box' => 'nullable|string|max:5',
                'mail_city' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'postal_code' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'company_email' => 'nullable|max:191|email:rfc,spoof,filter|' . Rule::requiredIf($this->multiSteps),
                'website' => 'nullable|string|' . Rule::requiredIf($this->multiSteps),
                'company_mobile' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_telephone' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_fax' => 'nullable|numeric',
                'profession_license_number' => 'nullable|numeric',
                'profession_license_issue_date' => 'nullable|date|date_format:Y-m-d|before:' . now()->addDay()->format('Y-m-d'),
                'profession_license_expiry_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:profession_license_issue_date',
                'capital' => 'nullable|numeric|' . Rule::requiredIf($this->multiSteps),
                'company_objectives' => 'nullable|string|max:500|' . Rule::requiredIf($this->multiSteps),
                'list_in_stock_market' => 'nullable|between:0,1|' . Rule::requiredIf($this->multiSteps),
                'stock_market_name' => 'nullable|string|' . Rule::requiredIf(function () {
                    return $this->list_in_stock_market;
                }),
            ],
            'company_holders_jsc' => [
                'company_holders_owners' => ['array', $this->user_as_holder || !$this->multiSteps ? 'min:0' : 'min:1'],
            ],
            'company_managers' => [
                'company_managers' => ['array', !$this->multiSteps ? 'min:0' : 'min:1'],
            ],
            'company_signatories' => [
                'company_signatories' => ['array', !$this->multiSteps ? 'min:0' : 'min:1'],
            ],
            'company_individuals' => [
                'company_individuals' => ['array', !$this->multiSteps ? 'min:0' : 'min:1'],
            ],
            'documents_corporate_jsc' => [
                //if company nationality is jo and parent company
                'jo_parent_register_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->nationality_id == $this->jordan && $this->is_parent == 1 && (!array_key_exists('jo_parent_register_certificate', $this->company_documents))),
                'jo_parent_concern_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->nationality_id == $this->jordan && $this->is_parent == 1 && (!array_key_exists('jo_parent_concern_certificate', $this->company_documents))), // to do to be within last three months
                'jo_parent_incorporation_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->nationality_id == $this->jordan && $this->is_parent == 1 && (!array_key_exists('jo_parent_incorporation_certificate', $this->company_documents))),
                'jo_parent_profession_license' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->nationality_id == $this->jordan && $this->is_parent == 1 && (!array_key_exists('jo_parent_profession_license', $this->company_documents))),
                'jo_parent_authorized_dealers' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->nationality_id == $this->jordan && $this->is_parent == 1 && (!array_key_exists('jo_parent_authorized_dealers', $this->company_documents))),

                // if company nationality is NOT jo and parent company
                'not_jo_parent_register_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->nationality_id != $this->jordan && $this->is_parent == 1 && (!array_key_exists('not_jo_parent_register_certificate', $this->company_documents)))),
                'not_jo_parent_concern_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->nationality_id != $this->jordan && $this->is_parent == 1 && (!array_key_exists('not_jo_parent_concern_certificate', $this->company_documents)))),
                'good_standing_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->nationality_id != $this->jordan && $this->is_parent == 1 && (!array_key_exists('good_standing_certificate', $this->company_documents)))),
                'not_jo_parent_incorporation_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->nationality_id != $this->jordan && $this->is_parent == 1 && (!array_key_exists('not_jo_parent_incorporation_certificate', $this->company_documents)))),
                'authorized_signatories' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->nationality_id != $this->jordan && $this->is_parent == 1 && (!array_key_exists('authorized_signatories', $this->company_documents)))),
                // if company is Subsidiary
                'subsidiary_register_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->is_parent == 0 && (!array_key_exists('subsidiary_register_certificate', $this->company_documents)))),
                'parent_register_certificate' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->is_parent == 0 && (!array_key_exists('parent_register_certificate', $this->company_documents)))),
                'subsidiary_profession_license' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
                'subsidiary_authorized_dealers' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' . Rule::requiredIf($this->multiSteps && ($this->is_parent == 0 && (!array_key_exists('subsidiary_authorized_dealers', $this->company_documents)))),
            ],
            'terms_and_conditions' => [
                'receive_calls' => 'nullable',
                'real_beneficiary' => 'required|in:1',
            ],
        ];

        if ($this->form == 'profile_information' && $this->multiSteps) {
            if ($this->main_user_political_person == '0') {
                $rules['profile_information']['main_user_political_confirm'] = 'required|in:1';
            }
            $rules['profile_information']['main_user_us_citizenship_confirm'] = 'required|in:1';
        }

        if (!$this->multiSteps) {
            $oneStepRules = [];

            array_merge($rules, [
                'birthdate' => 'nullable|date|date_format:Y-m-d|before:-18 years',
                'gender_id' => 'nullable|exists:genders,id,deleted_at,NULL',
            ]);

            $rules['terms_and_conditions']['real_beneficiary'] = 'nullable';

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
