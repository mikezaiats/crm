<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\RegisterWithLegalDocumentsJob;
use App\Mail\NewExpoIbOfferMail;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\AppType;
use App\Models\IbOffer;
use App\Models\Order;
use App\Models\Currency;
use App\Models\OrderType;
use App\Models\Referral;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Rules\UniquePhone;
use App\Rules\UnsignedInteger;
use App\Rules\ValidCombinedPhone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ExpoOnboardingController extends Controller
{
    public function index(Request $request, $type = null)
    {
        $existingClientTab = false;
        $user = $frontIdPath = $backIdPath = null;
        $submitDisabled = false;
        $submitDisabledMessage = null;
        $isAgent = false;

        // Get active sales applications with user full names
        $referrals = Application::query()
            ->whereHas('appType', function ($q) {
                $q->where('name', AppType::EMPLOYEE);
            })
            ->active()
            ->select('applications.id', DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"))
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->pluck('full_name', 'id')
            ->toArray();

        $salesApps = Application::query()
            ->whereHas('user.role', function ($q) {
                $q->whereIn('name', Role::$account_manager_roles);
            })
            ->active()
            ->select('applications.id', DB::raw("CONCAT(users.first_name, ' ', users.last_name) as full_name"))
            ->join('users', 'users.application_id', '=', 'applications.id')
            ->pluck('full_name', 'id')
            ->toArray();

        // Fetch countries and lead sources
        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        // Check if existing client tab should be active
        if ($request->filled('email') || $request->filled('phone')) {
            $existingClientTab = true;

            $userPhone = $request->filled('phone');
            if ($request->filled('phone') && $request->filled('post_code')) {
                $userPhone = convert_to_e164_with_hyphen($request->get('phone'), $request->get('post_code'));
            }

            $user = User::query()
                ->when($request->filled('phone'), fn ($q) => $q->phone($userPhone))
                ->when(
                    $request->filled('email'),
                    fn ($q) =>
                    $q->where('email', $request->get('email'))
                )
                ->whereHas('application.appType', function ($q) {
                    $q->whereIn('name', AppType::$registrable);
                })
                ->with([
                    'userDocument',
                    'application.appType',
                ])
                ->first();

            if ($user) {
                $isAgent = $this->isAgent($user?->application);
                $isIndividual = $user?->application->appType->name === AppType::INDIVIDUAL;

                $frontIdPath = $user?->userDocument?->firstWhere('type', 'id_card_1')?->path;
                $backIdPath = $user?->userDocument?->firstWhere('type', 'id_card_2')?->path;
                $isApprovedApplication = $user->can('approved-account');

                if ($isAgent) {
                    if ($isApprovedApplication) {
                        $submitDisabled = false;
                    } else {
                        $submitDisabled = true;
                        $request->session()->flash('validation_msg', trans('content.client_not_completed'));
                    }
                } elseif ($isIndividual) {
                    $submitDisabled = true;
                    if ($isApprovedApplication) {
                        $request->session()->flash('validation_msg', trans('content.individual_account_approved'));
                    } else {
                        $request->session()->flash('validation_msg', trans('content.individual_account_not_approved'));
                    }
                }
            }
        }

        $legalForms = AccountForm::getLegalForms();

        if (!$request->type) {
            $request->type = 'new';
        }

        return view('templates.crm.admin.expo_onboarding.index', compact(
            'referrals',
            'salesApps',
            'countries',
            'existingClientTab',
            'legalForms',
            'user',
            'frontIdPath',
            'backIdPath',
            'request',
            'submitDisabled',
            'submitDisabledMessage',
            'isAgent',
        ));
    }

    /**
     * Implementation scope:
     * 1. New Client: register a new application as agent
     * 2. Existing Client:
     *  2.1 If Agent; return a message to user and CX team will disabled/delete the old app and create a new one
     *  2.2 If Individual:
     *      2.2.1 if approved: convert to agent, create add_new_ib_offer order, send legal documents email
     *      2.2.2 if not approved: return a message to user and CX team will disabled/delete the old app and create a new one
     */
    public function store(Request $request)
    {
        $applicationId = $request->get('application_id');

        if ($applicationId) {
            $this->handleExistingApplication($request, $applicationId);
        } else {
            $this->handleNewApplication($request);
        }

        $request->session()->flash('success', trans('content.request_submitted_successfully'));

        return redirect()->route('expo-onboarding.index');
    }

    /**
     * Handle existing application flow
     */
    private function handleExistingApplication(Request $request, int $applicationId): void
    {
        $application = Application::query()->find($applicationId);

        $rules = $formKeys = [];

        if ($this->isAgent($application)) {
            $rules = array_merge($rules, [
                'existing.ib_offer_agent' => 'required'
            ]);
        }

        $request->validate($rules);

        if ($this->isAgent($application)) {
            // Agent: create add_new_ib_offer order
            $this->createOrderForApplication($application, 'add_new_ib_offer');

            $formKeys = $this->isAgent($application) ? ['expo-ib-offer-agent'] : [];

            if ($application->approved != Application::APPROVED) {
                $application->approved = '1';
                $application->save();
            }
        }

        $legal_forms = AccountForm::getLegalForms();
        $file_name = $legal_forms['expo-ib-offer-agent'] ?? null;
        $newFileName = $application->id.'_'.$file_name;

        Storage::copy('/storage/account-forms/'.$file_name, 'storage/ib-offers/'.$newFileName);

        // Create IbOffer record
        IbOffer::query()->create([
            'application_id' => $application->id,
            'offer_document' => $newFileName,
        ]);

        $registrationMailer = new NewExpoIbOfferMail($application->mainUser, 'en');

        $mailerBcc = null;

        dispatch(new RegisterWithLegalDocumentsJob(
            $application->mainUser,
            $registrationMailer,
            $mailerBcc,
            $application->appType->name,
            $formKeys
        ))->onQueue(config('queue.connections.database.queue_notify'));
    }

    /**
     * Handle new application flow
     */
    private function handleNewApplication(Request $request)
    {
        $userPhone = convert_to_e164_with_hyphen($request->get('phone'), $request->get('post_code'));

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,NULL,id,deleted_at,NULL',
            'post_code' => ['required', 'string', 'regex:/^\+?[0-9]{1,5}$/'],
            'phone' => [
                'required',
                'string',
                'between:8,11',
                new UnsignedInteger(),
                new UniquePhone($userPhone),
                new ValidCombinedPhone($request->get('post_code')),
            ],
            'country' => 'required|exists:countries,id',
            'referral_app_id' => 'required|exists:applications,id',
            'sales_app_id' => 'required|exists:applications,id',
            'id_type' => 'required|in:id_card,passport',
            'front_id' => ['required'],
            'back_id' => ['nullable', Rule::requiredIf($request->get('id_type') == 'id_card')],
            'confirmation.ib_offer' => 'required',
            'confirmation.expo_introducing_broker' => 'required',
            'confirmation.expo_client_referral' => 'required',
            'confirmation.expo_terms_and_conditions' => 'required',
            'confirmation.expo_privacy_policy' => 'required',
            'confirmation.customer_service_agreement' => 'required',
            'confirmation.best_execution_policy' => 'required',
        ]);

        // to remove 'confirmation.' prefix from keys
        if (isset($validatedData['confirmation'])) {
            $validatedData = array_merge($validatedData, $validatedData['confirmation']);
            unset($validatedData['confirmation']);
        }

        // add additional required fields
        $validatedData['referral'] = Referral::query()->where('ref_code', 'expo-dubai-2025')->value('id') ?? null;

        // add new W-Wallet with 0 balance
        $validatedData['wallet_currency'] = Currency::query()->where('code', 'USD')->value('id');

        Application::createUserApplication($validatedData, 'agent');
    }

    /**
     * Create an order for a specific application
     */
    private function createOrderForApplication($application, $orderKey)
    {
        $orderType = OrderType::query()->where('key', $orderKey)->firstOrFail();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'order',
            type: $orderType->name,
            affiliate_website_id: site_current()->id
        );

        return Order::query()->create([
            'user_id' => $application->mainUser->id,
            'application_id' => $application->id,
            'role_id' => $assignedRole->id,
            'ip_address' => ip_address(),
            'order_type_id' => $orderType->id,
            'status' => Order::STATUS_PENDING,
            'executed_by' => auth()->user()?->id ?? $application->mainUser->id,
        ]);
    }

    /**
     * Determine if the application is an agent
     */
    private function isAgent(Application $application): bool
    {
        return in_array($application->appType->name, Role::$agent_roles);
    }

    /**
     * Convert a completed application to agent type
     */
    private function convertToAgent(Application $application): void
    {
        $agentTypeId = AppType::query()->where('name', 'agent')->value('id');

        if (!in_array($application->appType->name, AppType::$partnerAppTypes)) {
            $application->app_type_id = $agentTypeId;

            $strength = Application::prepareProfileStrength('agent', $application->mainUser);
            $strength['ib_offer'] = 1;

            $application->profile_strength = json_encode($strength);
            $application->save();

            $agentRoleId = Role::query()->where(['name' => 'agent', 'registrable' => 1])->value('id');

            User::query()->where('application_id', $application->id)->update(['role_id' => $agentRoleId]);
        }

        $application->approved = $application->completed;
        $application->save();
    }
}
