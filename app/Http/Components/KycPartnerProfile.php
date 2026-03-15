<?php

namespace App\Http\Components;

use App\Events\User\UserProfileInformationUpdated;
use App\Jobs\UpdateMtAccountInfoJob;
use App\Mail\ChangePasswordNotifyCS;
use App\Models\Application;
use App\Models\AppType;
use App\Models\CountryEntityRiskLevel;
use App\Models\Gender;
use App\Models\Role;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserExtra;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\AcceptedRegulationCountry;
use App\Rules\StrongPassword;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Traits\HandlesKycStepNavigation;
use App\Traits\KYCSubmission;
use App\Traits\RedirectsImpersonationUser;
use App\Traits\WithCustomFileUploads;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Livewire\Component;

/*
    Account type: Agent individual , Affiliate , Referral , Hybrid
    Entities: Global , Africa
*/
class KycPartnerProfile extends Component
{
    use KYCSubmission;
    use WithCustomFileUploads;
    use RedirectsImpersonationUser;
    use HandlesKycStepNavigation;

    public $user;

    public $data;

    public $birthdate;

    public $company;

    public $app_strength;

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

    public $front_id;

    public $back_id;

    public $utility_bills;

    public $phone_number;

    public $post_code;

    public $affiliate_company;

    public $affiliate_website;

    public $affiliate_additional_info;

    public $upload_type;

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

    public $declaration_country;

    public $errorMessage = false;

    public $stepsStatus = [];

    public $proof_of_residence_types = [];

    public function updatedDocsUploaded()
    {
        $this->docs_uploaded = true;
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

            $this->completed_profile = $this->app_strength['strength_data']['profile_information'][$this->user->id] == 1 ?? false;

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

        if (in_array($this->form, ['documents',  'documents-residence-indv']) || (!$this->multiSteps && in_array('documents', $this->forms))) {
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
                $this->signature = $userExtra->signature;
                $this->date = $userExtra->date;
                $this->address_confirm = isset($userExtra->address_confirm) && $userExtra->address_confirm == '1' ? true : false;
                $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at ? true : false;
                if ($this->user->can('access-africa-regulation')) {
                    $this->extra_country = $userExtra->country;
                }
            }

            if ($this->user->can('access-global-regulation')) {
                $this->proof_of_residence_type = 'proof_of_residence';
                if (!empty($this->name_as_per_id)) {
                    $this->proof_of_residence_type = 'declaration_of_address';
                }

                if (!empty($this->country)) {
                    $this->resolveProofOfResidenceTypes((int) $this->country);
                }

                if ($this->proof_of_residence_type === 'declaration_of_address') {
                    $this->declaration_country = $userExtra->country;
                }
            } else {
                if (!empty($this->country)) {
                    $this->resolveProofOfResidenceTypes((int) $this->country);
                }
            }
        }

        if ($userExtra && ($this->form == 'terms-and-conditions' || (!$this->multiSteps && in_array('terms_and_conditions', $this->forms)))) {
            $this->trading_on_behalf = $userExtra->trading_on_behalf;
            $this->show_beneficiary_name = $userExtra->trading_on_behalf ? true : false;
            $this->real_beneficiary_name = $userExtra->real_beneficiary_name;
            $this->show_political_position_name = $userExtra->politically_person == '1' ? true : false;
            $this->show_political_position_confirm = isset($userExtra->politically_person) && $userExtra->politically_person == '0' ? true : false;
            $this->politically_person = $userExtra->politically_person;
            $this->political_position = $userExtra->political_position;
            $this->citizenship_confirmed_at = $userExtra->citizenship_confirmed_at ? true : false;

            if ($userExtra->politically_person == '0') {
                $this->politically_exposed_confirm = true;
            } else {
                $this->politically_exposed_confirm = false;
            }
        }
    }

    public function updatedProofOfResidenceType()
    {
        switch ($this->proof_of_residence_type) {
            case 'proof_of_residence':
            case 'kra':
                $this->show_kra = true;
                $this->show_affidavit = false;
                $this->name_as_per_id = null;
                $this->residence_address = null;
                $this->apartment = null;
                $this->street = null;
                $this->town = null;
                $this->declaration_country = null;
                $this->extra_country = null;
                $this->signature = null;
                $this->date = null;
                $this->address_confirm = false;

                break;

            case 'affidavit':
                $this->show_kra = false;
                unset($this->user_documents['kra']);
                $this->show_affidavit = true;
                $this->kra = null;

                break;
        }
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

        if (
            ($this->multiSteps == false && in_array('documents', $this->forms)) ||
            (in_array($this->form, ['documents', 'personal-information', 'documents-residence-indv']))) {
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

            if (
                ($this->id_wise_enabled && $this->form == 'documents') ||
                (!$this->id_wise_enabled && $this->form == 'documents-residence-indv') ||
                !$this->multiSteps
            ) {
                $userExtra->name_as_per_id = $this->name_as_per_id;
                $userExtra->residence_address = $this->residence_address;
                $userExtra->apartment = $this->apartment;
                $userExtra->street = $this->street;
                $userExtra->town = $this->town;
                $userExtra->country = $this->proof_of_residence_type === 'declaration_of_address' ? $this->declaration_country : $this->extra_country;
                $userExtra->signature = $this->signature;
                $userExtra->date = $this->proof_of_residence_type === 'declaration_of_address' ? now() : $this->date;
                $userExtra->address_confirm = isset($this->address_confirm) && $this->address_confirm ? '1' : null;

                if ($this->kra) {
                    $userExtra->expiry_date = empty($this->expiry_date) ? null : $this->expiry_date;
                }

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
                $this->user->userDocument->where('type', 'kra')->first()?->delete();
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

        // Check if user or admin upload all required documents
        $required_documents = [
            'id_card_1',
        ];

        if (!$this->id_wise_enabled) {
            $required_documents[] = 'id_card_2';
        }

        if ($this->user->can('access-africa-regulation')) {
            if (($key = array_search('utility_bill', $required_documents)) !== false) {
                unset($required_documents[$key]);
            }

            if (!array_diff_key(array_flip($required_documents), $this->user_documents) && ($this->kra_completed || $this->affidavit_completed)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
            }
        } else {
            // return true if all required documents is uploaded
            if (!array_diff_key(array_flip($required_documents), $this->user_documents)) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('documents->' . $this->user->id, $this->user);
            }
        }

        UserProfileInformationUpdated::dispatch($this->user->application);
    }

    public function mount(User $user, $multiSteps = false)
    {
        $this->user = $user;

        $this->id_wise_enabled = (bool) affiliate_config_key('idwise_enabled', $this->user->application?->affiliateWebsite?->iso ?? null);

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

        $this->country = $this->user->country_id;

        $this->genders = Gender::getGenders()->toArray();

        // get the correct strength data keys
        $prepare_profile_strength = Application::prepareProfileStrength($this->user->application->appType->name, $this->user);
        $prepare_profile_strength_keys = array_keys($prepare_profile_strength);
        sort($prepare_profile_strength_keys);

        // get the current strength data keys
        $strength_data = $this->app_strength['strength_data'] ?? [];
        $strength_data_keys = array_keys($strength_data);
        sort($strength_data_keys);

        if ($prepare_profile_strength_keys !== $strength_data_keys) {
            $this->user->application->profile_strength = json_encode($prepare_profile_strength);
            $this->user->application->save();

            $strength_data = $prepare_profile_strength;
        }

        $this->forms = array_filter(array_keys(array_reverse($strength_data)), function ($value) {
            return $value != 'ib_offer';
        });

        // push the documents to the last step
        if (in_array('documents', $this->forms)) {
            unset($this->forms[array_search('documents', $this->forms)]);
            rsort($this->forms);
            $this->forms[] = 'documents';
        }

        if (affiliate_config_key('idwise_enabled', $this->user->application?->affiliateWebsite?->iso)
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

        $formToStrengthKey = [
            'documents-residence-indv' => 'documents',
            'documents' => 'documents',
            'profile_information' => 'profile_information',
            'terms_and_conditions' => 'terms_and_conditions',
        ];

        $this->stepsStatus = $this->getStepsStatus(
            $this->forms,
            $this->app_strength,
            $formToStrengthKey
        );

        $this->fetch($this->currentStep);
    }

    public function render()
    {
        $this->dispatch('DocumentReady');

        return view('components.kyc-partner-profile');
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
                (
                    $this->user->$form_mapping_field ||
                    $this->user->userExtra?->$form_mapping_field ||
                    isset($this->company?->$form_mapping_field)
                )) {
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

    private function stepRules($form)
    {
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
                'affiliate_company' => 'nullable|string|max:191',
                'affiliate_website' => 'nullable|url|max:191',
                'affiliate_additional_info' => 'nullable|string|max:191',
                'password' => [
                    'nullable',
                    'min:8',
                    new StrongPassword($this->user)
                ],
            ],
            'upload-options' => [
                'upload_type' => $this->id_wise_enabled && $this->multiSteps && !array_key_exists('id_card_1', $this->user_documents) && !array_key_exists('id_card_2', $this->user_documents) ? ['required', Rule::in(['upload', 'scan_qr'])] : 'nullable',
            ],
            'documents' => [
                'front_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf(!$this->id_wise_enabled
                        && $this->is_user
                        && !array_key_exists('id_card_1', $this->user_documents)),
                'back_id' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->is_user
                        && !$this->id_wise_enabled
                        && !array_key_exists('id_card_2', $this->user_documents)
                        && $this->user->userCitizenship?->country_code != 'TH'),
                'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                    Rule::requiredIf($this->id_wise_enabled
                        && $this->is_user
                        && !array_key_exists('utility_bill', $this->user_documents)
                        && $this->user->userCitizenship?->country_code != 'TH'),
            ],
            'documents-residence-indv' => [],
            'terms-and-conditions' => [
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

        $documentsKey = ($this->user->can('access-africa-regulation') ||
            $this->user->can('access-global-regulation')) && $this->id_wise_enabled
            ? 'documents'
            : 'documents-residence-indv';

        $rules[$documentsKey] = array_merge($rules[$documentsKey] ?? [], $this->residenceRules());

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

    /**
     * @return string[]
     */
    private function residenceRules(): array
    {
        return match (true) {
            $this->user->can('access-africa-regulation') => $this->africaResidenceRules(),
            $this->user->can('access-global-regulation') => $this->globalResidenceRules(),
            default => $this->defaultResidenceRules(),
        };
    }

    private function africaResidenceRules(): array
    {
        $residenceRules = [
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

        if ($this->proof_of_residence_type == 'affidavit' && $this->multiSteps) {
            $residenceRules['address_confirm'] = 'in:1';
        }

        return $residenceRules;
    }

    private function defaultResidenceRules(): array
    {
        return [
            'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf(
                    !$this->id_wise_enabled &&
                    $this->is_user &&
                    !array_key_exists('utility_bill', $this->user_documents) &&
                    $this->user->userCitizenship?->country_code !== 'TH'
                ),
        ];
    }

    private function globalResidenceRules(): array
    {
        $residenceRules = [
            'utility_bills' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288|' .
                Rule::requiredIf(
                    $this->is_user && !array_key_exists('utility_bill', $this->user_documents)
                    && $this->user->userCitizenship?->country_code != 'TH'
                ),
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
                    && $this->proof_of_residence_type === 'declaration_of_address'
                ),
            'street' => 'nullable|' .
                Rule::requiredIf(
                    $this->multiSteps
                    && $this->proof_of_residence_type === 'declaration_of_address'
                ),
            'town' => 'nullable|string|max:255|' .
                Rule::requiredIf(
                    $this->multiSteps
                    && $this->proof_of_residence_type === 'declaration_of_address'
                ),
            'declaration_country' => 'nullable|string|max:255|' .
                Rule::requiredIf(
                    $this->multiSteps
                    && $this->proof_of_residence_type === 'declaration_of_address'
                ),
            'signature' => 'nullable|string|max:255|' .
                Rule::requiredIf(
                    $this->multiSteps
                    && $this->proof_of_residence_type === 'declaration_of_address'
                ),
            'address_confirm' => 'nullable',
        ];

        if ($this->multiSteps) {
            if (count($this->proof_of_residence_types) > 1) {
                $residenceRules['proof_of_residence_type'] = 'required|in:' . implode(',', (array) $this->proof_of_residence_types);
            }

            if ($this->proof_of_residence_type == 'declaration_of_address') {
                $residenceRules['address_confirm'] = 'required|accepted';
            }
        }

        return $residenceRules;
    }

    public function updatedCountry(): void
    {
        if ($this->country) {
            $this->resolveProofOfResidenceTypes((int) $this->country);
        }
    }

    private function resolveProofOfResidenceTypes(int $countryId): void
    {
        if ($this->user->can('access-global-regulation')) {
            $this->proof_of_residence_type = 'proof_of_residence';
            $this->proof_of_residence_types = UserDocument::$proof_of_residence_types;
        } else {
            $this->proof_of_residence_type = 'kra';
            $this->proof_of_residence_types = ['kra', 'affidavit'];
        }

        if (!empty($this->name_as_per_id)) {
            $this->proof_of_residence_type = 'declaration_of_address';
        }

        $affiliate_website_id = $this->user->application->affiliate_website_id;

        if ($countryId && $affiliate_website_id) {
            $risk = CountryEntityRiskLevel::query()
                ->where('country_id', $countryId)
                ->where('affiliate_website_id', $affiliate_website_id)
                ->value('risk_level');

            if ($risk &&
                in_array(
                    CountryEntityRiskLevel::RISK_RATING[$risk],
                    ['medium_risk', 'high_risk', 'enhanced_high_risk'],
                    true
                )) {
                if ($this->user->can('access-global-regulation')) {
                    $this->proof_of_residence_types = ['proof_of_residence'];
                    $this->proof_of_residence_type = 'proof_of_residence';
                } else {
                    $this->proof_of_residence_types = ['kra'];
                    $this->proof_of_residence_type = 'kra';
                    $this->show_kra = true;
                    $this->show_affidavit = false;
                }
            }
        }
    }
}
