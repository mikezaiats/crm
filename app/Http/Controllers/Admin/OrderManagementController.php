<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderEnum;
use App\Events\KYC\KYCVerified;
use App\Events\User\UserApplicationApproved;
use App\Events\User\UserProfileInformationUpdated;
use App\Http\Controllers\Controller;
use App\Jobs\HandleStopOutGroupAdjustmentsJob;
use App\Jobs\ProcessDataExportJob;
use App\Libraries\CellxpertApi\Cellxpert;
use App\Libraries\Manaf\Customers;
use App\Mail\AdminApproveAttach;
use App\Mail\AdminApproveClientAttach;
use App\Mail\AdminApproveClientDetach;
use App\Mail\AdminApproveDetach;
use App\Mail\AdminRejectClientAttach;
use App\Mail\ApplicationSuspended;
use App\Mail\ApprovalFinancialInformation;
use App\Mail\ApproveAccountApplication;
use App\Mail\ApproveBecomeWholesale;
use App\Mail\ApproveNewIBOffer;
use App\Mail\ApproveOpenMtAccount;
use App\Mail\ApprovePreApprovedApplication;
use App\Mail\ApproveRequestCard;
use App\Mail\ApproveRequestMamAccount;
use App\Mail\ApproveRequestReport;
use App\Mail\ApproveSwapFreeRequest;
use App\Mail\ApproveUpdateAccountLeverage;
use App\Mail\ApproveUpdateAccountLeverageCs;
use App\Mail\ApproveUpdateProfileDocument;
use App\Mail\ApproveUpdateProfileInformation;
use App\Mail\CompleteAgentPreApprovedApplication;
use App\Mail\ComplianceApplicationApproval;
use App\Mail\CsOrderApprove;
use App\Mail\JoComplianceRejectApplication;
use App\Mail\NotifyActionAssignUpdate;
use App\Mail\NotifyOpenMtAccountIssue;
use App\Mail\NotifyRejectRequest;
use App\Mail\RegisterWelcomeAffiliate;
use App\Mail\RejectAccountApplication;
use App\Mail\RejectBecomeWholesale;
use App\Mail\RejectExtraDocumentOrder;
use App\Mail\RejectFinancialInformation;
use App\Mail\RejectOpenMtAccount;
use App\Mail\RejectRequestCard;
use App\Mail\RejectRequestDetach;
use App\Mail\RejectRequestInstrument;
use App\Mail\RejectRequestMamAccount;
use App\Mail\RejectRequestReport;
use App\Mail\RejectSwapFreeRequest;
use App\Mail\RejectUpdateAccountLeverage;
use App\Mail\RejectUpdateAccountLeverageCs;
use App\Mail\RejectUpdateProfileDocument;
use App\Mail\RejectUpdateProfileInformation;
use App\Mail\TradingSymbolNowAvailable;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Models\AppAvailableOffer;
use App\Models\AppClassification;
use App\Models\Application;
use App\Models\AppParentRelation;
use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\AppType;
use App\Models\AppWallet;
use App\Models\AsicQuestion;
use App\Models\BusinessSector;
use App\Models\Cellxpert\Account as CellxpertAccount;
use App\Models\Cellxpert\Affiliate;
use App\Models\Cellxpert\Lead as CellxpertLead;
use App\Models\CellxpertApplication;
use App\Models\CellxpertDefaultRule;
use App\Models\CellxpertSalesRule;
use App\Models\ClassificationOption;
use App\Models\Comment;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyHoldersOwnersDocument;
use App\Models\Country;
use App\Models\Currency;
use App\Models\DocumentType;
use App\Models\EmailTagSubType;
use App\Models\Gender;
use App\Models\IbOffer;
use App\Models\IngotAe\Registration as IngotAeRegistration;
use App\Models\Instrument;
use App\Models\InternalEvent;
use App\Models\MaritalStatus;
use App\Models\MtAccount;
use App\Models\MtAccountMamAttached;
use App\Models\MtAccountMamDetail;
use App\Models\MtGroup;
use App\Models\MtGroupShared;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PageView;
use App\Models\PaymentGateway;
use App\Models\PoliticallyPersonQuestion;
use App\Models\ProductCategory;
use App\Models\Professionalism;
use App\Models\Province;
use App\Models\ReferralLinksConfig;
use App\Models\Role;
use App\Models\SourceOfFundAnswer;
use App\Models\SourceOfFundQuestion;
use App\Models\SuspendedApplication;
use App\Models\TemporaryData;
use App\Models\TradingPlatform;
use App\Models\TradingServer;
use App\Models\User;
use App\Models\UserDocument;
use App\Models\UserEligibility;
use App\Models\UserEligibilityTrial;
use App\Models\UserExtra;
use App\Models\UserPoliticallyPersonAnswer;
use App\Models\UserSourceOfFundAnswer;
use App\Models\UserTitle;
use App\Payments\CliQGate2Pay;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\OrderTypeRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class OrderManagementController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $orders = Order::query()
            ->status('0')
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })
            ->whereHas('orderType', function ($t) {
                $t->whereDoesntHave('internalRequest');
            })->whereHas('role', function ($r) {
                $r->whereNotIn('name', Role::$client_roles);
            });

        if ($request->has('name')) {
            $name = $request->get('name');
            $orders->whereHas('application', function ($a) use ($name) {
                $a->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('order')) {
            $order_type = $request->get('order');
            $orders->order($order_type);
        }

        $regulation_entity_selected = $request->get('regulation_entity');
        if (!empty($regulation_entity_selected)) {
            $orders->whereHas('application.affiliateWebsite.regulationEntity', function ($e) use ($regulation_entity_selected) {
                $e->where('id', $regulation_entity_selected);
            });
        }

        $created_at_from_selected = $request->get('created_at_from');
        if (!empty($created_at_from_selected)) {
            $orders->whereDate('created_at', '>=', $created_at_from_selected);
        }

        $created_at_to_selected = $request->get('created_at_to');
        if (!empty($created_at_to_selected)) {
            $orders->whereDate('created_at', '<=', $created_at_to_selected);
        }

        if ($request->has('department')) {
            $orders->department($request->get('department'));
        }

        if ($request->has('app_id')) {
            $orders->whereIntegerInRaw('application_id', $request->app_id);
        }

        if ($request->has('country')) {
            $orders->whereHas('user.country', function ($c) use ($request) {
                $c->whereIntegerInRaw('id', $request->get('country'));
            });
        }

        if ($request->has('citizenship')) {
            $orders->whereHas('user.userCitizenship', function ($c) use ($request) {
                $c->whereIntegerInRaw('id', $request->get('citizenship'));
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $orders->whereHas('application', function ($a) use ($application_id) {
                $a->identifierId($application_id);
            });
        }

        if (!in_array($user->role->name, Order::$following_roles)) {
            $orders->whereHas('role', function ($r) use ($user) {
                $r->where('name', $user->role->name);
            });
        }

        $orders = $orders->with([
            'application.appType',
            'user.application.appType',
            'user.application.company',
            'user.country.riskLevels',
            'application.appRelation.followerApplication.appType',
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.closerApplication.appType',
            'application.appRelation.closerApplication.mainUser',
            'lastViewer.user.application.appType',
            'application.affiliateWebsite.regulationEntity',
        ])
            ->withAggregate('orderType', 'name')
            ->withAggregate('role', 'display_name')
            ->latest('id');

        if ($export) {
            return $orders;
        }

        $orders = $orders->paginate();

        $orders_types = resolve(OrderTypeRepositoryInterface::class)->getAllPluckNameAndId();

        $departments = resolve(RoleRepositoryInterface::class)->getAllIsDepartment();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        return view('templates.crm.admin.orders_management.index', compact(
            'orders',
            'request',
            'orders_types',
            'regulation_entities',
            'departments',
            'countries'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'pending_orders',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Pending User Orders',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
            session()->flash('info', __('content.request_failed'));

            report_error(['table_name' => 'export'], $e);
        }

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;

        $order = Order::query()->with([
            'orderLog.role:id,display_name',
            'orderLog.executedBy:id,first_name,last_name',
            'user.language',
            'application.affiliateWebsite',
            'application.appType',
            'mtAccount.mtGroup.tradingPlatform',
            'orderType',
        ])->findOrFail($id);

        PageView::createView($order);

        $auth_user = $this->user;

        if ($order->status != 0 && $auth_user->can('view-orders')) {
            return redirect()->route('orders.show', $id);
        }

        $check_order_auth = $order->checkRoleAccess($auth_user);

        if (!$auth_user->can('edit-manage_order') || !$check_order_auth) {
            $readonly = 'disabled';
        }

        return $this->edit($order, $readonly);
    }

    public function edit(Order $order, $readonly = null)
    {
        if (request()->route()->getActionMethod() == 'edit') {
            return redirect()->route('manage-orders.show', $order->id);
        }

        $auth_user = $this->user;

        $check_app_auth = $order->hasAccess($auth_user);
        if (!$check_app_auth || $order->status != '0') {
            abort(403);
        }

        $userExtra = $allowed_departments = $user_documents = $message = $viewed_by_compliance = $already_exists = null;
        $ib_offer = $countries = $agent_account = $trading_poa = $profit_tranfer = null;
        $new_data = $old_data = $app_payment_banks = $app_payment_gateways = $users_info = $is_documents = [];
        $app_users = $mt_group_details = $mt_account_leverage = $extra_data = $trading_platforms = $trading_servers = $partner_data = [];
        $currencies = $mt_account_details = $userExtraQuestionAndAnswers = $trading_platform = $product_category = $report_instruments = [];
        $maritalStatuses = $affiliate_fields = $account_equities = $departments = $leverages = [];
        $payment_gateway = $currency = $country = $available_mt_groups = $otherUserTradingAccounts = $changeStopOutMtAccountsList = null;
        $is_partner = false;

        $statuses = Order::$statuses;

        unset($statuses['-2']);

        $user_answers = [];

        $show_email_notification = true;
        $show_instrument_details = false;

        $entity = $order->user->application->affiliate_website_id;
        $approval_workflow = OrderEnum::getWorkflow();

        // if user isn't assigned to affiliate website
        if (!$entity) {
            $entity = array_key_first($approval_workflow);
        }

        if ($entity && array_key_exists($entity, $approval_workflow) && array_key_exists($order->orderType->key, $approval_workflow[$entity])) {
            $work_flow = $approval_workflow[$entity][$order->orderType->key];
            $allowed_departments = array_key_exists('departments', $work_flow) ? $work_flow['departments'] : [];

            if (count($allowed_departments) > 0) {
                $departments = Role::query()->whereIn('name', $allowed_departments)
                    ->where('is_department', 1)
                    ->pluck('display_name', 'id')->toArray();
                if (!in_array($auth_user->role->name, array_merge($work_flow['approval_role'], ['admin']))) {
                    unset($statuses['1']);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['rejectal_role'], ['admin']))) {
                    unset($statuses['-1']);
                }
            }
        } else {
            abort(401);
        }

        if (!$departments) {
            $departments = Role::getAuthDeptRoles($auth_user);
        }

        $types = UserDocument::$document_types;

        $countries = Country::getCountries(true);

        $genders = Gender::getGenders();

        $application = $order->application;

        $user = $user_order = $order->user;

        $user->load([
            'application',
            'gender'
        ]);

        $profile_strength_details = json_decode($application->profile_strength, true);

        $comments = $order->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $app_users = $application->user;
        foreach ($app_users as $u) {
            $users_info[$u->id] = [
                'id' => $u->id,
                'first_name' => $u->first_name,
                'last_name' => $u->last_name,
            ];
        }

        switch ($order->orderType->key) {
            case 'add_new_ib_offer':
                $ib_offer = IbOffer::query()->where('application_id', $order->application_id)->orderBy('created_at', 'desc')->first();

                break;
            case 'complete_ib_offer':
                $userExtra = $order->extra_data;

                $ib_offer = IbOffer::query()->where('application_id', $order->application_id)->first();

                $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

                $trading_servers = TradingServer::query()->active()->type('real')->pluck('display_name', 'id')->toArray();

                $currencies = Currency::where('is_walletable', 1)->pluck('code', 'id')->toArray();

                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                    if ($order->mt_group) {
                        append_attributes($order, ['mt_group_type' => 'shared_group']);
                    } elseif ($order->group_name) {
                        append_attributes($order, ['mt_group_type' => 'new_group']);
                    }
                }

                break;

            case 'join_partnership_program':
                if ($order->user->application->approved == 1 && $order->user->application->completed == 1) {
                    $readonly = 'disabled';
                    $message = __('content.not_approved');
                }

                $ib_offer = IbOffer::query()->where('application_id', $order->application_id)->first();

                $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

                $trading_servers = TradingServer::query()->active()->type('real')->pluck('display_name', 'id')->toArray();

                $currencies = Currency::where('is_walletable', 1)->pluck('code', 'id')->toArray();

                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                    if ($order->mt_group) {
                        append_attributes($order, ['mt_group_type' => 'shared_group']);
                    } elseif ($order->group_name) {
                        append_attributes($order, ['mt_group_type' => 'new_group']);
                    }
                }

                break;

            case 'application_verification':
            case 'documents_verification':
            case 'compliance_review':
                $is_partner = in_array($order->user?->application?->appType?->name, AppType::$partnerAppTypes)
                    && $order->user->can('access-global-regulation');

                if ($order->orderType->key != 'documents_verification') {
                    $app_payment_gateways = $application->appPaymentGateway->loadMissing('paymentGateway');

                    $app_payment_banks = $application->appPaymentBank;

                    if (in_array($user?->application?->affiliateWebsite?->iso, ['jo', 'global', 'africa', 'au', 'cyprus'])
                        && in_array($user->application->appType->name, ['individual', 'demo', 'corporate'])
                    ) {
                        if ($auth_user->role->name != 'compliance') {
                            $viewed_by_compliance = $order->viewers()->whereHas('user', function ($u) {
                                $u->whereHas('role', function ($r) {
                                    $r->where('name', 'compliance');
                                });
                            })->exists();
                        }
                    }

                    if ($application->appType->name == 'affiliate') {
                        $extra_info = $user->userExtra()->first();
                        $affiliate_fields['affiliate_company'] = $extra_info->company;
                        $affiliate_fields['affiliate_website'] = $extra_info->website;
                        $affiliate_fields['affiliate_additional_info'] = $extra_info->additional_info;
                    }

                    $extra_data = $order->extra_data;

                    $available_mt_groups = [];

                    $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();
                }

                if ($extra_data && is_array($extra_data) && array_key_exists('trading_platform_id', $extra_data)) {
                    $trading_platform = TradingPlatform::query()->where('id', $extra_data['trading_platform_id'])->value('name');
                }

                break;
            case 'update_profile_information':
                $tempUserInformation = TemporaryData::query()
                    ->where('order_id', $order->id)
                    ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'profile_information'])
                    ->first();

                $tempUserDocuments = TemporaryData::query()
                    ->where('order_id', $order->id)
                    ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'user_documents'])
                    ->first();

                $tempUserSourceOfIncome = TemporaryData::query()
                    ->where('order_id', $order->id)
                    ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'source_of_income'])
                    ->first();

                $tempPoliticallyPerson = TemporaryData::query()
                    ->where('order_id', $order->id)
                    ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'politically_person'])
                    ->first();

                // Mapping new and old user information data
                if ($tempUserInformation) {
                    $name = trans('content.user_details');
                    $new_data[$name] = json_decode($tempUserInformation->new, true);
                    $old_data[$name] = json_decode($tempUserInformation->old, true);

                    $countries = $place_of_birth = $business_country = Country::query()->pluck('name', 'id')->toArray();
                    $nationalities = Country::query()->pluck('nationality', 'id')->toArray();
                    $genders = Gender::query()->pluck('name', 'id')->toArray();
                    $maritalStatuses = MaritalStatus::query()->pluck('status', 'id')->toArray();
                    $user_titles = UserTitle::query()->pluck('name', 'id')->toArray();
                    $province = $business_province_id = Province::query()->pluck('name', 'id')->toArray();
                    $business_sector = BusinessSector::query()->pluck('name', 'id')->toArray();
                    $professionalism = Professionalism::query()->pluck('name', 'id')->toArray();
                    $business_sector_id = BusinessSector::query()->pluck('name', 'id')->toArray();

                    if (array_key_exists('email', $new_data[$name])) {
                        $check_if_email_exists = User::query()->where('email', $new_data[$name]['email'])->exists();
                        if ($check_if_email_exists) {
                            $new_data[$name]['email'] = $new_data[$name]['email'] . '<br><span class="text-danger">' . __('content.email_already_used') . '</span>';
                        }
                    }

                    foreach ($new_data[$name] as $k => &$item) {
                        $item = ($k == 'country_id' || $k == 'business_country_id' || $k == 'country') ? ($countries[$item] ?? $item) : $item;
                        $item = ($k == 'citizenship_id') ? ($nationalities[$item] ?? $item) : $item;
                        $item = ($k == 'gender_id') ? ($genders[$item] ?? $item) : $item;
                        $item = ($k == 'marital_status_id') ? ($maritalStatuses[$item] ?? $item) : $item;
                        $item = ($k == 'user_title_id') ? ($user_titles[$item] ?? $item) : $item;
                        $item = ($k == 'place_of_birth') ? ($place_of_birth[$item] ?? $item) : $item;
                        $item = ($k == 'province_id' || $k == 'business_province_id') ? ($province[$item] ?? $item) : $item;
                        $item = ($k == 'business_sector') ? ($business_sector[$item] ?? $item) : $item;
                        $item = ($k == 'professionalism_id') ? ($professionalism[$item] ?? $item) : $item;
                        $item = ($k == 'business_sector_id') ? ($business_sector_id[$item] ?? $item) : $item;
                        $item = ($k == 'politically_person') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'show_political_position_confirm') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'politically_exposed_confirm') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'trading_on_behalf') ? ($item == 0 ? __('content.no') : __('content.yes')) : $item;
                        $item = ($k == 'citizenship_confirmed_at') ? ($item == 1 ? now() : __('content.no')) : $item;
                        $item = ($k == 'address_confirm') ? ($item == 0 ? __('content.no') : __('content.yes')) : $item;
                        $item = ($k == 'proof_of_residence_type') ? ($item == 'proof_of_residence' ? __('content.proof_of_residence') : __('content.declaration_of_address')) : $item;
                    }

                    foreach ($old_data[$name] as $k => &$item) {
                        $item = ($k == 'country_id' || $k == 'business_country_id' || $k == 'country') ? ($countries[$item] ?? $item) : $item;
                        $item = ($k == 'citizenship_id') ? ($nationalities[$item] ?? $item) : $item;
                        $item = ($k == 'gender_id') ? ($genders[$item] ?? $item) : $item;
                        $item = ($k == 'marital_status_id') ? ($maritalStatuses[$item] ?? $item) : $item;
                        $item = ($k == 'user_title_id') ? ($user_titles[$item] ?? $item) : $item;
                        $item = ($k == 'place_of_birth') ? ($place_of_birth[$item] ?? $item) : $item;
                        $item = ($k == 'province_id' || $k == 'business_province_id') ? ($province[$item] ?? $item) : $item;
                        $item = ($k == 'business_sector') ? ($business_sector[$item] ?? $item) : $item;
                        $item = ($k == 'professionalism_id') ? ($professionalism[$item] ?? $item) : $item;
                        $item = ($k == 'business_sector_id') ? ($business_sector_id[$item] ?? $item) : $item;
                        $item = ($k == 'politically_person') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'show_political_position_confirm') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'politically_exposed_confirm') ? ($item == 1 ? __('content.yes') : __('content.no')) : $item;
                        $item = ($k == 'trading_on_behalf') ? ($item == 0 ? __('content.no') : __('content.yes')) : $item;
                        $item = ($k == 'address_confirm') ? ($item == 0 ? __('content.no') : __('content.yes')) : $item;
                        $item = ($k == 'proof_of_residence_type') ? ($item == 'proof_of_residence' ? __('content.proof_of_residence') : __('content.declaration_of_address')) : $item;
                    }
                }

                // Mapping new and old user documents data
                if ($tempUserDocuments) {
                    $name = trans('content.user_documents');
                    $new_data_json = json_decode($tempUserDocuments->new, true);
                    foreach ($new_data_json as $nKey => &$nVal) {
                        if (is_json($nVal)) {
                            $nVal = json_decode($nVal, true);
                        }
                    }

                    $old_data_json = json_decode($tempUserDocuments->old, true);
                    foreach ($old_data_json as $oKey => &$oVal) {
                        if (is_json($oVal)) {
                            $oVal = json_decode($oVal, true);
                        }
                    }

                    $new_data[$name] = $new_data_json['user_documents'];
                    $old_data[$name] = $old_data_json['user_documents'];

                    $is_documents[$name] = true;
                }

                // Mapping new and old user source of income data
                if ($tempUserSourceOfIncome) {
                    $name = trans('content.source_of_income');

                    $source_of_fund_questions = SourceOfFundQuestion::getTranslatedContent(
                        SourceOfFundQuestion::query()
                            ->where('affiliate_website_id', $order->application->affiliate_website_id)
                            ->get(),
                        session('locale')
                    );

                    $source_of_fund_answers = SourceOfFundAnswer::getTranslatedContent(
                        SourceOfFundAnswer::query()
                            ->get(),
                        session('locale')
                    );

                    $new_data_source = json_decode($tempUserSourceOfIncome->new, true);
                    $old_data_source = json_decode($tempUserSourceOfIncome->old, true);

                    $newQuestions = $oldQuestions = [];

                    foreach ($new_data_source as $type => $values) {
                        foreach ($values as $key => $value) {
                            $questionId = abs(filter_var($key, FILTER_SANITIZE_NUMBER_INT));
                            $question = $source_of_fund_questions->firstWhere('id', $questionId);
                            $answer = $value;
                            $oldAnswer = $old_data_source[$type][$key] ?? '-';

                            if ($question->has_answer == '1') {
                                if (is_array($value)) {
                                    $answer = $source_of_fund_answers->whereIn('id', $value)->pluck('name')->implode(', ');
                                    $oldAnswer = $source_of_fund_answers->whereIn('id', $oldAnswer)->pluck('name')->implode(', ');
                                } else {
                                    $answer = $source_of_fund_answers->where('id', $value)->value('name');
                                    $oldAnswer = $source_of_fund_answers->where('id', $oldAnswer)->value('name');
                                }
                            }

                            $newQuestions[$question->name] = $answer ?? '-';
                            $oldQuestions[$question->name] = $oldAnswer;
                        }
                    }

                    $new_data[$name] = $newQuestions;
                    $old_data[$name] = $oldQuestions;
                }

                // Mapping new and old politically exposed person data
                if ($tempPoliticallyPerson) {
                    $name = trans('content.client_eligibility');

                    $politically_person_questions = PoliticallyPersonQuestion::query()
                        ->translated()
                        ->where('affiliate_website_id', $order->application->affiliate_website_id)
                        ->get();

                    $new_data_political = json_decode($tempPoliticallyPerson->new, true);
                    $old_data_political = json_decode($tempPoliticallyPerson->old, true);

                    $newQuestions = $oldQuestions = [];

                    foreach ($new_data_political as $type => $values) {
                        $allKeys = array_unique(
                            array_merge(
                                array_keys($values),
                                array_keys($old_data_political[$type] ?? [])
                            )
                        );

                        foreach ($allKeys as $key) {
                            $questionId = abs(filter_var($key, FILTER_SANITIZE_NUMBER_INT));
                            $question = $politically_person_questions->firstWhere('id', $questionId);

                            if (!$question) {
                                continue;
                            }

                            $oldValue = $old_data_political[$type][$key] ?? 0;
                            $newValue = $new_data_political[$type][$key] ?? 0;

                            $oldAnswer = $oldValue ? 'Yes' : ($oldValue == null ? '-' : 'No');
                            $newAnswer = $newValue ? 'Yes' : ($newValue == null ? '-' : 'No');

                            $newQuestions[$question->name] = $newAnswer;
                            $oldQuestions[$question->name] = $oldAnswer;
                        }
                    }

                    $new_data[$name] = $newQuestions;
                    $old_data[$name] = $oldQuestions;
                }

                break;
            case 'update_profile_documents':
                $data = TemporaryData::query()->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'user_documents'])->first();
                if ($data) {
                    $new_data_json = json_decode($data->new, true);
                    $old_data_json = json_decode($data->old, true);

                    foreach ($new_data_json as $key => $value) {
                        if (Str::startsWith($key, 'holder')) {
                            $id = explode('_', $key)[1];
                            $name = CompanyHoldersOwners::find($id)->name;
                        } else {
                            $name = trans("content.$key");
                        }

                        $new_data[$name] = json_decode($value, true);
                        $old_data[$name] = json_decode($old_data_json[$key], true);
                        $is_documents[$name] = true;
                    }
                }

                break;
            case 'open_a_real_account':
                $extra_data = $order->extra_data;
                if ($extra_data && array_key_exists('mt_group_id', $extra_data)) {
                    $mt_group_details = MtGroup::query()
                        ->where('id', $extra_data['mt_group_id'])
                        ->with(['currency', 'tradingPlatform'])->first();

                    $available_mt_groups = MtGroup::query()
                        ->active()
                        ->whereIn('id', $extra_data['available_mt_groups'] ?? [])
                        ->get();

                    $leverages = (array) $mt_group_details?->leverages ?? [];
                    if ($extra_data && !empty($extra_data) && array_key_exists('leverage', $extra_data)) {
                        $selected_leverage = $extra_data['leverage'];
                        if (!in_array($selected_leverage, $leverages)) {
                            $leverages[] = $selected_leverage;
                        }
                    } else {
                        $leverages[] = $mt_group_details?->default_leverage;
                    }
                }

                if ($extra_data &&
                    array_key_exists('agent_number', $extra_data) &&
                    array_key_exists('is_requested_from_agent', $extra_data)
                ) {
                    $agent_number = $extra_data['agent_number'];

                    $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

                    $available_mt_groups = [];
                }

                if ($extra_data && is_array($extra_data) && array_key_exists('trading_platform_id', $extra_data)) {
                    $trading_platform = TradingPlatform::query()->where('id', $extra_data['trading_platform_id'])->value('name');
                }

                break;
            case 'update_account_leverage':
            case 'request_dynamic_leverage':
                $extra_data = $order->extra_data;
                if ($extra_data && !empty($extra_data) && array_key_exists('leverage', $extra_data)) {
                    $mt_account_leverage = $extra_data['leverage'];
                }

                $mt_account = $order->mtAccount;

                try {
                    if ($mt_account->isReal()) {
                        $mt_account_details = $mt_account->metaTraderRealAccount;
                    } else {
                        $mt_account_details = $mt_account->metaTraderDemoAccount;
                    }
                } catch (Throwable $e) {
                    report_error(['table_name' => 'mt_accounts'], $e);
                }

                if ($extra_data && !empty($extra_data) && array_key_exists('agent_number', $extra_data)) {
                    append_attributes($mt_account_details, ['agent_number' => $extra_data['agent_number']]);
                }

                $otherUserTradingAccounts = [];
                if ($order->orderType->key == 'request_dynamic_leverage') {
                    $otherUserTradingAccounts = MtAccount::query()
                        ->where('application_id', $order->application_id)
                        ->where('id', '!=', $mt_account->id)
                        ->realAccounts()
                        ->activeAccount()
                        ->with(['metaTraderRealAccount' , 'mtGroup.tradingPlatform'])
                        ->get();
                }

                break;
            case 'request_new_instrument':
                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                }

                $already_exists = Instrument::query()
                    ->where('symbol', $order->extra_data['symbol'])
                    ->where('product_category_id', $order->extra_data['product_category_id'])
                    ->exists();

                if ($already_exists) {
                    unset($statuses['1']);
                }

                if (in_array($auth_user->role->name, array_merge($work_flow['approval_role'], $work_flow['rejectal_role']))) {
                    $show_email_notification = true;
                }

                if (in_array($auth_user->role->name, array_merge($work_flow['details']))) {
                    $show_instrument_details = true;
                }

                $trading_platform = TradingPlatform::query()->where('id', $order->trading_platform_id)->value('name');
                $product_category = ProductCategory::query()->where('id', $order->product_category_id)->value('name');

                break;
            case 'request_new_report':
                $extra_data = $order->extra_data;

                if ($extra_data) {
                    append_attributes($order, $extra_data);
                }

                $report_instruments = Instrument::whereIn('id', $order->instrument_ids)->pluck('symbol')->toArray();

                // get trading platform
                if (array_key_exists('trading_platform', $extra_data)) {
                    $trading_platform_id = $extra_data['trading_platform'];

                    // get user trading accounts
                    $mt_accounts_arr = MtAccount::getUserRealMtAccounts($user_order);

                    $mt_accounts_arr->loadMissing([
                        'metaTraderRealAccount'
                    ]);

                    foreach ($mt_accounts_arr as $item) {
                        if ($item->isReal()) {
                            $account_details = $item->metaTraderRealAccount;
                        } else {
                            $account_details = $item->metaTraderDemoAccount;
                        }
                        $equityObject[] = $account_details;
                    }

                    try {
                        if ($equityObject) {
                            foreach ($equityObject as $q) {
                                if ($q) {
                                    $account_equities[$q->login] = $q->equity;
                                }
                            }
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }
                }

                break;
            case 'request_open_mam_account':
                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                }

                $agent_account = MtAccount::query()
                    ->activeAccount()
                    ->where('id', $order->login_number)->with([
                        'mtGroup.tradingPlatform',
                        'mtGroup.currency',
                    ])->first();

                break;
            case 'request_mam_attach':
                $extra_data = $order->extra_data;
                if ($extra_data) {
                    $mam_account_id = $extra_data['mam_account_id'];
                    $agent_account = MtAccount::query()
                        ->where('id', $mam_account_id)->pluck('login')->first();
                    if (array_key_exists('trading_poa', $extra_data)) {
                        $trading_poa = $extra_data['trading_poa'];
                    }
                    if (array_key_exists('profit_tranfer', $extra_data)) {
                        $profit_tranfer = $extra_data['profit_tranfer'];
                    }
                }

                break;
            case 'request_mam_detach':
                $extra_data = $order->extra_data;
                if ($extra_data) {
                    $mam_account_id = $extra_data['mam_account_id'];
                    if (array_key_exists('trading_poa', $extra_data)) {
                        $trading_poa = $extra_data['trading_poa'];
                    }
                    $agent_account = MtAccount::query()->where('id', $mam_account_id)->pluck('login')->first();
                }

                break;
            case 'become_sophisticated':
            case 'become_wholesale':
                // get documents
                $user_documents = collect();

                if ($order->orderType->key == 'become_sophisticated') {
                    $doc = $user->userDocument()->whereIn('type', UserDocument::$sophisticated_documents)->get();
                    $test = $user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first();

                    if ($test?->pass) {
                        $user_answers = UserEligibility::query()->whereHas('asicQuestion', function ($q) {
                            $q->where('type', AsicQuestion::WHOLESALE);
                        })->where('application_id', $user->application_id)->with('asicQuestion', 'asicAnswer')->latest('id')->get();
                    }
                } elseif ($order->orderType->key == 'become_wholesale') {
                    $doc = $user->userDocument()->whereIn('type', UserDocument::$wholesale_documents)->get();
                }
                if ($doc->isNotEmpty()) {
                    $user_documents->push($doc);
                }

                break;
            case 'cliq_verification_request':
                $extra_data = $order->extra_data;

                if ($extra_data) {
                    append_attributes($order, $extra_data);
                }

                break;
            case 'stop_out_level_five_percent':
                $mt_account_ids = $order->extra_data['mt_account_ids'] ?? [];

                $changeStopOutMtAccountsList = MtAccount::query()->realAccounts()
                    ->where('application_id', $order->application_id)
                    ->with(['metaTraderRealAccount' , 'mtGroup.tradingPlatform:id,name'])
                    ->when($mt_account_ids, function ($query) use ($mt_account_ids) {
                        return $query->whereIn('id', $mt_account_ids);
                    }, function ($query) {
                        return $query->whereHas('mtGroup', function ($query) {
                            $query->whereIn('name', InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_MANUAL);
                        });
                    })
                    ->get();

                break;

            case 'verify_financial_information':
                $extra_data = $order->extra_data;
                $country = Country::query()->where('id', $extra_data['country_id'])->value('name');
                $currency = Currency::query()->where('id', $extra_data['currency_id'])->value('code');

                if ($extra_data) {
                    append_attributes($order, $extra_data, $country, $currency);
                }

                break;
        }

        $strength_keys = json_decode($application->profile_strength, true);
        $mt_groups_types = MtGroup::$groups_types;
        $referral_link_types = ReferralLinksConfig::$link_types;

        $data_view = compact(
            'extra_data',
            'application',
            'order',
            'departments',
            'statuses',
            'comments',
            'types',
            'readonly',
            'old_data',
            'new_data',
            'is_documents',
            'ib_offer',
            'app_payment_gateways',
            'app_payment_banks',
            'countries',
            'app_users',
            'user_documents',
            'users_info',
            'profile_strength_details',
            'mt_group_details',
            'mt_account_leverage',
            'trading_platforms',
            'trading_servers',
            'currencies',
            'genders',
            'mt_account_details',
            'userExtra',
            'maritalStatuses',
            'affiliate_fields',
            'trading_platform',
            'product_category',
            'report_instruments',
            'agent_account',
            'trading_poa',
            'profit_tranfer',
            'account_equities',
            'viewed_by_compliance',
            'user_answers',
            'payment_gateway',
            'currency',
            'country',
            'show_email_notification',
            'show_instrument_details',
            'already_exists',
            'strength_keys',
            'mt_groups_types',
            'referral_link_types',
            'is_partner',
            'leverages',
            'message',
            'available_mt_groups',
            'trading_platform',
            'otherUserTradingAccounts',
            'changeStopOutMtAccountsList'
        );

        return view('templates.crm.admin.orders_management.edit', $data_view);
    }

    public function update(Request $request, $id)
    {
        $order = Order::query()->with([
            'user.application',
            'application',
            'user.language',
            'orderType',
            'role',
        ])->findOrFail($id);

        $auth_user = $this->user;

        $check_app_auth = $order->hasAccess($auth_user);
        if (!$check_app_auth || $order->status != '0') {
            abort(403);
        }

        $entity = $order->user->application->affiliate_website_id;
        $approval_workflow = OrderEnum::getWorkflow();

        if (!$entity) {
            $entity = array_key_first($approval_workflow);
        }

        $statuses = Order::$statuses;
        unset($statuses['-2']);

        $departments = [];
        if ($entity && array_key_exists($order->orderType->key, $approval_workflow[$entity])) {
            $work_flow = $approval_workflow[$entity][$order->orderType->key];
            $allowed_departments = array_key_exists('departments', $work_flow) ? $work_flow['departments'] : [];
            if (count($allowed_departments) > 0) {
                $departments = Role::query()->whereIn('name', $allowed_departments)
                    ->where('is_department', 1)
                    ->pluck('id')->toArray();

                if (!in_array($auth_user->role->name, array_merge($work_flow['approval_role'], ['admin']))) {
                    unset($statuses['1']);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['rejectal_role'], ['admin']))) {
                    unset($statuses['-1']);
                }
            }
        } else {
            abort(401);
        }

        if (!$departments) {
            $departments = array_keys(Role::getAuthDeptRoles($auth_user));
        }

        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL|in:' . implode(',', (array) $departments),
            'comment' => 'nullable|string',
            'key' => 'nullable',
            'status' => 'required|in:' . implode(',', array_keys($statuses)),
            'report_link' => 'nullable',
            'password' => 'nullable',
            'group_name' => 'nullable|string|max:191',
            'agent_number' => 'nullable|numeric',
            'trading_platform' => 'nullable|exists:trading_platforms,id,deleted_at,NULL',
            'currency' => 'nullable|exists:currencies,id,deleted_at,NULL',
            'mt_group' => 'nullable',
            'referral_links_config' => 'nullable',
            'mt_group_type' => 'nullable',
            'offer' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:12288',
            'leverage' => 'nullable|integer',
            'agnet_mt_group' => 'nullable|exists:mt_groups,id,deleted_at,NULL',
        ];

        if ($request['status'] == '1' && in_array($order->orderType->key, ['complete_ib_offer', 'join_partnership_program'])) {
            $rules['portal_type'] = 'required|in:ingot,cellxpert';

            switch ($request->portal_type) {
                case 'ingot':
                    $rules['mt_group_type'] = 'required';
                    $rules['referral_links_config'] = 'required';
                    $rules['agent_number'] .= '|required';

                    if ($request['mt_group_type'] == 'shared_group') {
                        $rules['mt_group'] = 'required';
                    } elseif ($request['mt_group_type'] == 'new_group') {
                        $rules['trading_server'] = 'required|exists:trading_servers,id,deleted_at,NULL';
                        $rules['trading_platform'] = [
                            'required',
                            'exists:trading_platforms,id,deleted_at,NULL',
                            Rule::in(TradingServer::query()->where('id', $request['trading_server'])->pluck('trading_platform_id')->toArray()),
                        ];
                        $rules['currency'] = 'required|exists:currencies,id,deleted_at,NULL';
                        $rules['group_name'] .= '|required_if:mt_group_type,new_group';
                    }

                    break;

                case 'cellxpert':
                    $rules['cellxpert_currency'] = 'required|exists:currencies,id,deleted_at,NULL';
                    $rules['cellXpert_mt_group'] = 'required';

                    break;
            }
        }

        if ($order->status == '-1' || $request['status'] == '-1' && !in_array($order->orderType->key, ['compliance_review'])) {
            $rules['comment'] .= '|required';
            $rules['key'] .= '|required';
        }

        if (in_array($order->orderType->key, ['request_new_report'])) {
            $rules['report_link'] .= "|required|regex:/^\S*$/u";
        }

        if ($request['status'] == '1' && in_array($order->orderType->key, ['request_open_mam_account'])) {
            $rules['agent_number'] .= '|required';
            $rules['group_name'] .= '|required';
            $rules['password'] .= '|required';
        }

        if ($request['status'] == '1' && in_array($order->orderType->key, ['swap_free'])) {
            $rules['comment'] .= '|required';
        }

        if ($request['status'] == '1' && $order->extra_data && array_key_exists('agent_number', $order->extra_data) && in_array($order->orderType->key, ['application_verification', 'open_a_real_account'])) {
            $rules['trading_platform'] .= '|required';
            $rules['agnet_mt_group'] .= '|required';
        }

        $this->validate(request(), $rules);

        $status = 'success';
        $status_message = null;

        $user_order = $order->user;
        $user_locale = $user_order->language->abbreviation ?? 'en';
        $user_full_name = $user_order->getUserHolderName();
        $application_id = $order->application_id;
        $extra_data = $order->extra_data;

        $offer = null;

        if (in_array($order->orderType->key, ['complete_ib_offer', 'request_open_mam_account', 'join_partnership_program'])) {
            if ($request->portal_type) {
                $extra_data['portal_type'] = $request->portal_type;
            }

            switch ($request->portal_type) {
                case 'ingot':
                    $group_name = $request->get('group_name');
                    $agent_number = $request->get('agent_number');
                    $mt_group_type = $request->get('mt_group_type');
                    $mt_group = $request->get('mt_group');
                    $currency = $request->get('currency');
                    $trading_platform = $request->get('trading_platform');
                    $trading_server = $request->get('trading_server');

                    $extra_data['group_name'] = $group_name;
                    $extra_data['agent_number'] = $agent_number;
                    $extra_data['trading_platform'] = $trading_platform;
                    $extra_data['trading_server'] = $trading_server;

                    break;

                case 'cellxpert':
                    $mt_group = $request->get('cellXpert_mt_group');
                    $currency = $request->get('cellxpert_currency');
                    $mt_group_type = 'shared_group';
                    if ($mt_group) {
                        $trading_platform = MtGroup::query()->whereIntegerInRaw('id', $mt_group)->pluck('trading_platform_id')->toArray();
                    }
                    $agent_number = null;

                    break;
            }
        }

        if (in_array($order->orderType->key, ['join_partnership_program', 'complete_ib_offer'])) {
            if ($extra_data && array_key_exists('offer', $extra_data)) {
                $offer = $extra_data['offer'];
            }

            if (isset($trading_platform)) {
                $extra_data['trading_platform'] = $trading_platform;
            }

            if (isset($currency)) {
                $extra_data['currency'] = $currency;
            }
        }

        $offer_id = null;
        if (in_array($order->orderType->key, ['complete_ib_offer', 'join_partnership_program'])) {
            if ($extra_data && array_key_exists('offer_id', $extra_data) && $extra_data['offer_id'] != null) {
                $offer_id = $extra_data['offer_id'];
            } else {
                $offer_id = IbOffer::query()->where('application_id', $application_id)->value('id');
                $extra_data['offer_id'] = $offer_id;
            }

            if (isset($mt_group_type) && $mt_group_type == 'shared_group') {
                $extra_data['mt_group'] = $mt_group;
            }
        }

        if (in_array($order->orderType->key, ['request_new_report'])) {
            $report_link = $request->report_link;
            $extra_data['report_link'] = $report_link;
            $order->extra_data = append_attributes($extra_data);
        }

        if (in_array($order->orderType->key, ['request_new_instrument']) && $request->status != '-1') {
            $already_exists = Instrument::query()
                ->where('symbol', $order->extra_data['symbol'])
                ->where('product_category_id', $order->extra_data['product_category_id'])
                ->exists();

            if (!$already_exists && in_array($auth_user->role->name, array_merge($work_flow['details']))) {
                $new_data = $this->validate($request, [
                    'margin' => 'required|string|max:191',
                    'contract_size' => 'required',
                    'commission' => 'required',
                    'swap_long' => 'required',
                    'swap_short' => 'required',
                    'min_spread' => 'required',
                    'markup_spread' => 'required',
                ]);

                $extra_data = array_merge($extra_data, $new_data);
                $order->save();
            }
        }

        // if order is application verification and user app type is partnership enable cs from upload offer
        if (in_array($order->orderType->key, ['application_verification']) && in_array($order->user->application?->appType?->name, AppType::$partnerAppTypes)) {
            if ($request->hasFile('offer')) {
                $file = $request->file('offer');
                $file_name = file_upload('/storage/offers', $file);
                $extra_data['offer_path'] = $file_name;
                $order->extra_data = append_attributes($extra_data);
                $order->save();
            }
        }

        $notify_roles = Role::notificationListBasedWorkflow(
            category: 'order',
            type: $order->orderType->key,
            affiliate_website_id: $user_order->application->affiliate_website_id
        );

        if ($order->status != '1' && $request['status'] == '1') {
            switch ($order->orderType->key) {
                case 'application_verification':
                    if ($idNumber = $request->get('id_number')) {
                        if ($order->user->userExtra()?->exists()) {
                            $order->user->userExtra()->update(['id_number' => $idNumber]);
                        } else {
                            $order->user->userExtra()->create(['id_number' => $idNumber]);
                        }
                    }

                    $this->approveApplication($order->application_id);

                    if ($extra_data && array_key_exists('agent_number', $extra_data)) {
                        $response = $this->openRealMtAccount($request, $order);
                        $status = $response['status'];
                        $status_message = $response['status_message'];
                    }

                    try {
                        $is_cellxpert_lead = CellxpertLead::query()->where('lead_id', $order->application_id)->first();
                        if ($is_cellxpert_lead) {
                            CellxpertLead::LeadRegister($is_cellxpert_lead);
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    if ($order->user->can('access-jsc-regulation') || $order->user->can('access-africa-regulation')) {
                        $compliance_role = Role::assigneeBasedWorkflow('order', 'compliance_review', $order->user->application->affiliate_website_id);

                        $compliance_order = OrderType::query()->where('key', 'compliance_review')->first();
                        if ($compliance_order) {
                            Order::query()->create([
                                'user_id' => $order->user_id,
                                'application_id' => $order->application_id,
                                'order_type_id' => $compliance_order->id,
                                'role_id' => $compliance_role->id,
                                'executed_by' => $auth_user->id,
                                'status' => Order::STATUS_PENDING,
                                'ip_address' => ip_address(),
                            ]);
                        }
                    } else {
                        KYCVerified::dispatch($order->application);
                    }

                    try {
                        $account_manager_email = AppParentRelation::getDepartmentManagerEmails($order->application_id);
                        if ($account_manager_email) {
                            $notify_roles[] = $account_manager_email;
                        }

                        if (!empty($notify_roles)) {
                            Mail::to($notify_roles)->send(new CsOrderApprove($order, $auth_user));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    if ($request['send_mail'] && !$order->user->can('access-africa-regulation')) {
                        try {
                            if (in_array($order->application->appType->name, AppType::$partnerAppTypes)) {
                                Mail::to($user_order->email)->locale($user_locale)->send(new CompleteAgentPreApprovedApplication($order, $user_order, $request['comment'], $user_locale));
                            } else {
                                $affWebsiteName = $user_order->application->affiliateWebsite?->name;
                                $preApproved = site_config('app_pre_approved', $affWebsiteName);
                                if ($preApproved && $preApproved == 'yes') {
                                    $support_email = site_config('site_support_email', $affWebsiteName);
                                    Mail::to($user_order->email)->locale($user_locale)->send(new ApprovePreApprovedApplication($user_order, $support_email, $user_locale, $request['comment']));
                                } else {
                                    Mail::to($user_order->email)->locale($user_locale)->send(new ApproveAccountApplication($user_order, $user_locale, $request['comment']));
                                }
                            }
                        } catch (Throwable $e) {
                            report_error(['table_name' => 'orders'], $e);
                        }
                    }

                    break;
                case 'documents_verification':
                    $profile_strength = Application::prepareProfileStrength($user_order->application->appType->name, $user_order->application->mainUser);

                    $user_order->application->profile_strength = json_encode($profile_strength);
                    $user_order->application->save();

                    $this->approveApplication($order->application_id);

                    break;

                case 'compliance_review':
                    try {
                        $account_manager_email = AppParentRelation::getDepartmentManagerEmails($order->application_id);
                        if ($account_manager_email) {
                            $notify_roles[] = $account_manager_email;
                        }

                        if ($notify_roles) {
                            Mail::to($notify_roles)->send(new ComplianceApplicationApproval($order));
                        }

                        if ($request['send_mail'] && $order->user->can('access-africa-regulation')) {
                            if (in_array($order->application->appType->name, AppType::$partnerAppTypes)) {
                                Mail::to($user_order->email)->locale($user_locale)->send(new CompleteAgentPreApprovedApplication($order, $user_order, $request['comment'], $user_locale));
                            } else {
                                $affWebsiteName = $user_order->application->affiliateWebsite?->name;
                                $preApproved = site_config('app_pre_approved', $affWebsiteName);
                                if ($preApproved && $preApproved == 'yes') {
                                    $support_email = site_config('site_support_email', $affWebsiteName);
                                    Mail::to($user_order->email)->locale($user_locale)->send(new ApprovePreApprovedApplication($user_order, $support_email, $user_locale, $request['comment']));
                                } else {
                                    Mail::to($user_order->email)->locale($user_locale)->send(new ApproveAccountApplication($user_order, $user_locale, $request['comment']));
                                }
                            }
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    KYCVerified::dispatch($order->application);

                    break;

                case 'complete_ib_offer':
                case 'join_partnership_program':
                    $mt_account_id = null;

                    if ($offer_id) {
                        $ib_offer = IbOffer::find($offer_id);

                        if (array_key_exists('offer_id', $extra_data)) {
                            $trading_platform_id = $extra_data['trading_platform'];
                            $currency_id = $extra_data['currency'];
                        } else {
                            $trading_platform_id = $request->trading_platform;
                            $currency_id = $request->currency;
                        }

                        $trading_server_id = $request->trading_server;

                        if ($agent_number) {
                            // get agent group based platform and server
                            $mt_group_id = MtGroup::query()
                                ->where('trading_platform_id', $trading_platform_id)
                                ->where('trading_server_id', $trading_server_id)
                                ->where('currency_id', $currency_id)
                                ->where('account_type', 'agent')
                                ->where('affiliate_website_id', $user_order->application->affiliate_website_id)
                                ->active()
                                ->value('id');

                            if ($mt_group_id) {
                                $mt_account = MtAccount::query()
                                ->whereHas('mtGroup', function ($q) use ($trading_server_id) {
                                    $q->where('trading_server_id', $trading_server_id);
                                })
                                ->firstOrNew([
                                    'login' => $agent_number,
                                ], [
                                    'send_reports' => 0,
                                    'mt_group_id' => $mt_group_id,
                                    'application_id' => $application_id,
                                ]);
                                $mt_account->save();

                                $mt_account_id = $mt_account->id;
                            }

                            // update the offer
                            if (array_key_exists('offer_id', $extra_data)) {
                                $ib_offer->application_id = $application_id;
                                $ib_offer->mt_account_id = $mt_account_id;
                                $ib_offer->accounts_limit = $request->mt_account_limit ?? IbOffer::$max_limit;
                                if ($ib_offer->mtAccount?->mtGroup) {
                                    $ib_offer->mtAccount->mtGroup->trading_platform_id = $request->trading_platform;
                                    $ib_offer->mtAccount->mtGroup->currency_id = $request->currency;
                                }
                                $ib_offer->save();
                            }

                            if ($group_name) {
                                MtGroup::query()->create([
                                    'mt_account_id' => $mt_account_id,
                                    'trading_platform_id' => $trading_platform_id,
                                    'trading_server_id' => $trading_server_id,
                                    'account_type' => 'real',
                                    'currency_id' => $currency_id,
                                    'name' => $group_name,
                                    'display_name' => $group_name,
                                ]);
                            }
                        }

                        # In case of th agent assigned to shared group
                        if ($mt_group) {
                            foreach ($mt_group as $group) {
                                MtGroupShared::query()->updateOrCreate([
                                    'mt_group_id' => $group,
                                    'mt_account_id' => $mt_account_id ?? null,
                                    'application_id' => $application_id,
                                ]);
                            }
                        }

                        // if cellxpert agent and don't have mt account generate mt account
                        if ($request->portal_type == 'cellxpert' && !$mt_account_id) {
                            // create a cellxpert user
                            $celxpert_password = random_password();
                            $celxpert_username = $order->user->generateUniqueUsernameByEmail();

                            $affiliate_manager_id = null;
                            $account_manager_app_id = $order->application->appRelation?->closerApplication->id ?? null;
                            if ($account_manager_app_id) {
                                $affiliate_manager_id = CellxpertSalesRule::getAffiliateManagerId($account_manager_app_id);
                            }

                            if ($order->user->userExtra) {
                                $userExtra = $order->user->userExtra;
                            } else {
                                $userExtra = new UserExtra();
                                $userExtra->user_id = $order->user_id;
                            }

                            $affiliate_group_id = CellxpertDefaultRule::getAffiliateGroup($order->application->app_type_id, $order->user->country_id);

                            $bta = $order->user->application->appRelation?->parentApplication?->cellxpertApplication?->affiliate_id;
                            $create_aff = Cellxpert::register([
                                'Username' => $celxpert_username,
                                'Password' => $celxpert_password,
                                'FirstName' => $order->user->first_name,
                                'LastName' => $order->user->last_name,
                                'Email' => $order->user->email,
                                'Phone' => $order->user->phone,
                                'Country' => $order->user->country->country_code,
                                'City' => $order->user->city ?? null,
                                'Website' => $userExtra->website ?? null,
                                'Company' => $userExtra->company ?? null,
                                'AM' => $affiliate_manager_id,
                                'BTA' => $bta,
                                'ImportFromAffiliate' => $affiliate_group_id,
                            ]);

                            if ($create_aff['status'] == true && $create_aff['message']) {
                                $affiliate_id = $create_aff['message'];

                                Affiliate::query()->updateOrCreate([
                                    'user_id' => $order->application_id,
                                ], [
                                    'affiliate_id' => $affiliate_id,
                                ]);

                                CellxpertApplication::query()->updateOrCreate([
                                    'application_id' => $order->application_id,
                                ], [
                                    'affiliate_id' => $affiliate_id,
                                ]);

                                $userExtra->username = $celxpert_username;
                                $userExtra->save();

                                try {
                                    Mail::to($order->user->email)
                                        ->locale($user_locale)
                                        ->send(new RegisterWelcomeAffiliate($order->user, $celxpert_username, $celxpert_password));
                                } catch (Throwable $e) {
                                    report_error(['table_name' => 'orders'], $e);
                                }
                            } else {
                                $status_message = 'Cellxpert: ' . $create_aff['message'] ?? null;
                                $status = 'failed';

                                report_error(['table_name' => 'cellxpert', 'error' => $status_message]);
                            }
                        }

                        if ($status == 'success') {
                            $agent_app_type = AppType::query()->where('name', 'agent')->value('id');
                            $appTypeName = $order->application->appType->name;
                            if (!in_array($appTypeName, AppType::$partnerAppTypes)) {
                                $order->application->app_type_id = $agent_app_type;
                                // convert application to agent type
                                $strength = Application::prepareProfileStrength('agent', $order->application->mainUser);
                                $strength['ib_offer'] = $offer ? 1 : 0;
                                $order->application->profile_strength = json_encode($strength);
                                $order->application->save();

                                User::query()->where('application_id', $application_id)->update([
                                    'role_id' => Role::query()->where([
                                        'name' => 'agent',
                                        'registrable' => 1,
                                    ])->value('id'),
                                ]);
                            }

                            $this->approveApplication($application_id);
                        }
                    }

                    break;
                case 'add_new_ib_offer':
                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)->locale($user_locale)->send(new ApproveNewIBOffer($user_order, $user_locale, $request['comment']));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'update_profile_information':
                    $tempUserInformation = TemporaryData::query()
                        ->where('order_id', $order->id)
                        ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'profile_information'])
                        ->first();

                    $tempUserDocuments = TemporaryData::query()
                        ->where('order_id', $order->id)
                        ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'user_documents'])
                        ->first();

                    $tempUserSourceOfIncome = TemporaryData::query()
                        ->where('order_id', $order->id)
                        ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'source_of_income'])
                        ->first();

                    $tempPoliticallyPerson = TemporaryData::query()
                        ->where('order_id', $order->id)
                        ->where(['user_id' => $order->user_id, 'application_id' => $order->application_id, 'table_name' => 'politically_person'])
                        ->first();

                    if ($tempUserInformation) {
                        $data_to_edit = json_decode($tempUserInformation->new, true);
                        $user = User::query()->with(['userExtra'])->find($order->user_id);
                        $userAttributes = $user->getAttributes();

                        if (!$user->userExtra) {
                            UserExtra::query()->create(['user_id' => $user->id]);
                            $user->load('userExtra');
                        }

                        if (array_key_exists('show_political_position_confirm', $data_to_edit) || array_key_exists('politically_exposed_confirm', $data_to_edit)) {
                            unset($data_to_edit['show_political_position_confirm'], $data_to_edit['politically_exposed_confirm']);
                        }

                        if (array_key_exists('declaration_country', $data_to_edit)) {
                            $data_to_edit['country'] = $data_to_edit['declaration_country'];
                            unset($data_to_edit['declaration_country']);
                        }

                        if (array_key_exists('proof_of_residence_type', $data_to_edit)) {
                            unset($data_to_edit['proof_of_residence_type']);
                        }

                        if (isset($data_to_edit['politically_person']) && $data_to_edit['politically_person'] == true) {
                            $data_to_edit['politically_person'] = '1';
                        } elseif (isset($data_to_edit['politically_person']) && $data_to_edit['politically_person'] == false) {
                            $data_to_edit['politically_person'] = '0';
                        }

                        if (isset($data_to_edit['us_citizen']) && $data_to_edit['us_citizen'] == false) {
                            $data_to_edit['citizenship_confirmed_at'] = now();
                        } elseif (isset($data_to_edit['us_citizen']) && $data_to_edit['us_citizen'] == true) {
                            $data_to_edit['citizenship_confirmed_at'] = null;
                        }

                        if (isset($data_to_edit['citizenship_confirmed_at']) && $data_to_edit['citizenship_confirmed_at'] == false) {
                            $data_to_edit['citizenship_confirmed_at'] = null;
                        } elseif (isset($data_to_edit['citizenship_confirmed_at']) && $data_to_edit['citizenship_confirmed_at'] == '1') {
                            $data_to_edit['citizenship_confirmed_at'] = now();
                        }

                        if (isset($data_to_edit['trading_on_behalf']) && $data_to_edit['trading_on_behalf'] == true) {
                            $data_to_edit['trading_on_behalf'] = '1';
                        } elseif (isset($data_to_edit['trading_on_behalf']) && $data_to_edit['trading_on_behalf'] == false) {
                            $data_to_edit['trading_on_behalf'] = '0';
                        }

                        foreach ($data_to_edit as $key => $value) {
                            if ($key == 'address_confirm' && $value == false) {
                                $value = '0';
                            }

                            if ($value === '' || $value === null) {
                                $value = null;
                            }

                            if (array_key_exists($key, $userAttributes)) {
                                $user->{$key} = $value;
                            } else {
                                $user->userExtra->{$key} = $value;
                            }
                        }

                        $user->push();
                        $tempUserInformation->delete();
                    }

                    if ($tempUserDocuments) {
                        $documentTypes = DocumentType::query()->get();
                        $documents = (array) json_decode($tempUserDocuments->new, true)['user_documents'] ?? [];

                        foreach ($documents as $document => $value) {
                            UserDocument::query()->updateOrCreate([
                                'user_id' => $order->user_id,
                                'type' => $document,
                                'document_type_id' => $documentTypes->where('key', $document)->pluck('id')->first()
                            ], [
                                'path' => $value
                            ]);
                        }
                        $tempUserDocuments->delete();
                    }

                    if ($tempUserSourceOfIncome) {
                        $source_of_fund_questions = SourceOfFundQuestion::query()
                            ->where('affiliate_website_id', $order->application->affiliate_website_id)
                            ->get();

                        $newChanges = json_decode($tempUserSourceOfIncome->new, true);

                        foreach ($newChanges as $type => $values) {
                            foreach ($values as $key => $value) {
                                $questionId = abs(filter_var($key, FILTER_SANITIZE_NUMBER_INT));
                                $question = $source_of_fund_questions->firstWhere('id', $questionId);

                                if ($question->has_answer == '1') {
                                    if (is_array($value)) {
                                        $question->userSourceOfFundAnswer()
                                            ->where('user_id', $order->user_id)
                                            ->delete();
                                        foreach ($value as $answerValue) {
                                            UserSourceOfFundAnswer::query()->updateOrCreate([
                                                'user_id' => $order->user_id,
                                                'source_of_fund_question_id' => $questionId,
                                                'source_of_fund_answer_id' => $answerValue
                                            ]);
                                        }
                                    } else {
                                        UserSourceOfFundAnswer::query()->updateOrCreate([
                                            'user_id' => $order->user_id,
                                            'source_of_fund_question_id' => $questionId,
                                        ], [
                                            'source_of_fund_answer_id' => $value
                                        ]);
                                    }
                                } else {
                                    UserSourceOfFundAnswer::query()->updateOrCreate([
                                        'user_id' => $order->user_id,
                                        'source_of_fund_question_id' => $questionId
                                    ], [
                                        'answer_text' => $value
                                    ]);
                                }
                            }
                        }

                        $tempUserSourceOfIncome->delete();
                    }

                    if ($tempPoliticallyPerson) {
                        $political_questions = PoliticallyPersonQuestion::query()
                            ->where('affiliate_website_id', $order->application->affiliate_website_id)
                            ->get();

                        $newChanges = json_decode($tempPoliticallyPerson->new, true);

                        foreach ($newChanges as $type => $values) {
                            foreach ($values as $key => $value) {
                                $questionId = abs(filter_var($key, FILTER_SANITIZE_NUMBER_INT));

                                $lastQuestion = UserPoliticallyPersonAnswer::query()
                                    ->where('user_id', $order->user_id)
                                    ->where('kyc_questionnaire_id', $questionId)
                                    ->latest()
                                    ->first();

                                if ($lastQuestion && $key == $lastQuestion->kyc_questionnaire_id) {
                                    UserPoliticallyPersonAnswer::query()
                                        ->where('user_id', $order->user_id)
                                        ->where('kyc_questionnaire_id', '!=', $lastQuestion->id)
                                        ->delete();
                                }

                                UserPoliticallyPersonAnswer::query()->updateOrCreate([
                                    'user_id' => $order->user_id,
                                    'kyc_questionnaire_id' => $questionId,
                                ], [
                                    'answer_text' => $value
                                ]);
                            }
                        }
                    }

                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)->locale($user_locale)->send(new ApproveUpdateProfileInformation($user_order, $user_locale, $request['comment']));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'update_profile_documents':
                    $data = TemporaryData::query()->where('order_id', $id)->first();
                    $data_to_edit = json_decode($data?->new, true) ?? [];

                    foreach ($data_to_edit as $key => $value) {
                        $value = json_decode($value, true);
                        foreach ($value as $type => $path) {
                            if (Str::startsWith($key, 'holder')) {
                                $id = explode('_', $key)[1];
                                CompanyHoldersOwnersDocument::updateOrCreate(['type' => $type, 'company_holders_owners_id' => $id], ['path' => $path]);
                            } else {
                                UserDocument::query()->updateOrCreate(['type' => $type, 'user_id' => $order->user->id], ['path' => $path]);
                            }
                        }
                    }

                    $data?->delete();

                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)->locale($user_locale)->send(new ApproveUpdateProfileDocument($user_order, $user_locale, $request['comment']));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'open_a_real_account':
                    if ($extra_data && array_key_exists('mt_group_id', $extra_data) || array_key_exists('agent_number', $extra_data)) {
                        $response = $this->openRealMtAccount($request, $order);
                        $status = $response['status'];
                        $status_message = $response['status_message'];
                    }

                    break;
                case 'update_account_leverage':
                case 'request_dynamic_leverage':
                    $mtAccount = $order->mtAccount;
                    $mtGroup = $mtAccount->mtGroup;

                    $platform_code = $mtGroup->tradingPlatform->name;
                    $login = $mtAccount->login;

                    $leverage = $extra_data['leverage'];

                    switch (strtoupper($platform_code)) {
                        case 'MT4':
                            $meta_trader = new MetaTrader4();

                            break;
                        case 'MT5':
                            $meta_trader = new MetaTrader5();

                            break;
                    }

                    $update_leverage = $meta_trader->updateAccountLeverage([
                        'login' => $login,
                        'leverage' => $leverage,
                    ], $mtGroup);

                    $update_leverage = json_decode($update_leverage, true);

                    if ($update_leverage['status'] == 'success') {
                        try {
                            if ($request['send_mail']) {
                                Mail::to($user_order->email)->locale($user_locale)->send(new ApproveUpdateAccountLeverage($order, $user_locale, $request['comment']));
                            }

                            if ($notify_roles) {
                                Mail::to($notify_roles)->locale($user_locale)->send(new ApproveUpdateAccountLeverageCs($user_full_name, $login, $leverage, $user_locale));
                            }
                        } catch (Throwable $e) {
                            report_error(['table_name' => 'orders'], $e);
                        }
                    } else {
                        $request->session()->flash('fail', $update_leverage['message']);

                        return redirect()->route('manage-orders.index');
                    }

                    break;

                case 'stop_out_level_five_percent':
                    dispatch(new HandleStopOutGroupAdjustmentsJob(
                        userObj: $user_order,
                        mtAccounts: [],
                        changeMtGroups: false,
                        requestStatus: 'approved',
                        comment: $request['comment'],
                    ));

                    break;

                case 'request_new_instrument':
                    try {
                        if ($request['send_mail']) {
                            $notification_emails = Role::query()
                                ->whereIn('name', ['jr-customer-service', 'partnership-product'])
                                ->whereNotNull('department_email')->groupBy('department_email')
                                ->pluck('department_email')->toArray();

                            Mail::to($order->user->email)
                                ->locale($user_locale)
                                ->bcc($notification_emails)
                                ->send(new TradingSymbolNowAvailable($order, $user_locale, $request['comment']));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_new_report':
                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new ApproveRequestReport($user_order, $order, $report_link, $user_locale, $request['comment']));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_open_mam_account':
                    $login_number = $extra_data['login_number'];
                    $agent_account = MtAccount::query()->where('id', $login_number)->with([
                        'mtGroup',
                    ])->first();

                    if ($agent_account) {
                        $agent_group_trading_platform = $agent_account->mtGroup->trading_platform_id;
                        $agent_group_currency = $agent_account->mtGroup->currency_id;

                        $account_password = $request->password;
                        $new_group_name = $extra_data['group_name'];
                        $new_mam_login = $extra_data['agent_number'];

                        $mt_group = MtGroup::query()->create([
                            'trading_platform_id' => $agent_group_trading_platform,
                            'currency_id' => $agent_group_currency,
                            'account_type' => 'mam',
                            'name' => $new_group_name,
                            'display_name' => $new_group_name,
                        ]);

                        if ($mt_group) {
                            $mt_account = MtAccount::query()->create([
                                'login' => $new_mam_login,
                                'mt_group_id' => $mt_group->id,
                                'send_reports' => 0,
                                'application_id' => $order->application_id,
                            ]);

                            if ($mt_account) {
                                $frequency = $extra_data['frequency'];
                                $commission_fees = $extra_data['commission_fees'];
                                $performance_fees = $extra_data['performance_fees'];
                                MtAccountMamDetail::query()->create([
                                    'mt_account_id' => $mt_account->id,
                                    'frequency' => $frequency,
                                    'commission_fees' => $commission_fees,
                                    'performance_fees' => $performance_fees,
                                ]);
                            }
                        }

                        try {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new ApproveRequestMamAccount($user_order, $new_mam_login, $account_password, $user_locale, $request['comment']));
                        } catch (Throwable $e) {
                            report_error(['table_name' => 'orders'], $e);
                        }
                    }

                    break;

                case 'request_mam_attach':
                    $mam_account_id = $order->extra_data['mam_account_id'];
                    MtAccountMamAttached::query()->create([
                        'mt_account_id' => $order->mt_account_id,
                        'mam_account_id' => $mam_account_id,
                    ]);

                    $agent = User::query()->whereHas('application', function ($a) use ($mam_account_id) {
                        $a->whereHas('mtAccount', function ($m) use ($mam_account_id) {
                            $m->where('id', $mam_account_id);
                        });
                    })->first();

                    $mam_account = MtAccount::findOrFail($mam_account_id);
                    $client_account = MtAccount::findOrFail($order->mt_account_id);

                    Mail::to($agent->email)
                        ->locale($user_locale)
                        ->send(new AdminApproveAttach($user_order, $order, $mam_account, $client_account, $agent, $user_locale, $request['comment']));

                    Mail::to($user_order->email)
                        ->locale($user_locale)
                        ->send(new AdminApproveClientAttach($user_order, $order, $mam_account, $client_account, $user_locale, $request['comment']));

                    break;

                case 'request_mam_detach':
                    $mam_account_id = $order->extra_data['mam_account_id'];
                    MtAccountMamAttached::query()->where([
                        'mt_account_id' => $order->mt_account_id,
                        'mam_account_id' => $mam_account_id,
                    ])->update(['status' => '0']);

                    try {
                        $agent = User::query()->whereHas('application', function ($a) use ($mam_account_id) {
                            $a->whereHas('mtAccount', function ($m) use ($mam_account_id) {
                                $m->where('id', $mam_account_id);
                            });
                        })->first();

                        $mam_account = MtAccount::findOrFail($mam_account_id);
                        $client_account = MtAccount::findOrFail($order->mt_account_id);

                        Mail::to($agent->email)
                            ->locale($user_locale)
                            ->send(new AdminApproveDetach($user_order, $order, $mam_account, $client_account, $agent, $user_locale, $request['comment']));

                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new AdminApproveClientDetach($user_order, $order, $mam_account, $client_account, $user_locale, $request['comment']));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'become_sophisticated':
                    $user = $order->user;
                    $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);
                    $sophisticated = ClassificationOption::query()->where('key', 'sophisticated')->where('status', '1')->first();

                    if ($sophisticated) {
                        $app = AppClassification::updateOrCreate(
                            ['application_id' => $user->application_id],
                            ['classification_option_id' => $sophisticated->id]
                        );
                        $app->touch();

                        try {
                            // notify user for order approval
                            $mail = Mail::to($user->email);
                            if ($account_manager) {
                                $mail->cc($account_manager);
                            }
                            $mail->send(new CsOrderApprove($order, $auth_user, $request['comment']));
                        } catch (Throwable $e) {
                            report_error(['table_name' => 'orders'], $e);
                        }
                    } else {
                        $request->session()->flash('fail', trans('content.classification_rejected_order'));

                        return back();
                    }

                    break;

                case 'become_wholesale':
                    $user = $order->user;
                    $account_manager = $user->getAccountManager($user->application_id);
                    $wholesale = ClassificationOption::query()->where('key', 'wholesale')->where('status', '1')->first();
                    if ($wholesale) {
                        $app = AppClassification::updateOrCreate(
                            ['application_id' => $user->application_id],
                            ['classification_option_id' => $wholesale->id]
                        );
                        $app->touch();

                        try {
                            $user_locale = $user->language->abbreviation ?? 'en';
                            // notify user for order approval
                            $mail = Mail::to($user->email)->locale($user_locale);
                            if ($account_manager) {
                                $mail->bcc($account_manager->email);
                            }
                            $mail->send(new ApproveBecomeWholesale($user, $user_locale));
                        } catch (Throwable $e) {
                            report_error(['table_name' => 'orders'], $e);
                        }
                    } else {
                        $request->session()->flash('fail', trans('content.classification_rejected_order'));

                        return back();
                    }

                    break;
                case 'g2p_card_request':
                    $user = $order->user;
                    $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);
                    $user_locale = $user->language->abbreviation ?? 'en';

                    try {
                        AppPaymentGateway::updateOrCreate([
                            'application_id' => $order->application_id,
                            'payment_gateway_id' => PaymentGateway::query()->where('slug', 'gate-to-pay')->value('id'),
                        ], [
                            'account_number' => $order->extra_data['customer_id'],
                        ]);

                        $mail = Mail::to($user->email)->locale($user_locale);
                        if ($account_manager) {
                            $mail->cc($account_manager);
                        }
                        $mail->send(new ApproveRequestCard($order, $user_locale, $request['comment']));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'swap_free':
                    try {
                        if ($request['send_mail']) {
                            $user = $order->user;
                            $department_mail = Role::getRoleDepartmentEmail($order->role->name);

                            // notify user for order approval
                            $mail = Mail::to($user->email);
                            if ($department_mail) {
                                $mail->bcc($department_mail);
                            }
                            $mail->send(new ApproveSwapFreeRequest($order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'cliq_verification_request':
                    $user = $order->user;
                    $cliqId = $order->extra_data['cliqId'];

                    $response = resolve(CliQGate2Pay::class)->sendConfirmation(
                        cliqId: $cliqId,
                        user: $user,
                    );

                    $status = $response['status'];
                    $status_message = $response['message'];

                    if ($status == 'success') {
                        AppPaymentGateway::query()->updateOrCreate([
                            'application_id' => $user->application_id,
                            'payment_gateway_id' => $order->extra_data['payment_gateway_id'],
                            'account_number' => $order->extra_data['account_number']
                        ], [
                            'extra_data' => [
                                'wallet_type' => $order->extra_data['wallet_type']
                            ]
                        ]);
                    }

                    break;

                case 'verify_financial_information':
                    $user = $order->user;
                    $payment_gateway_id = $order->extra_data['payment_gateway_id'];
                    $payment_gateway = PaymentGateway::query()->find($payment_gateway_id);

                    if (!$payment_gateway) {
                        $request->session()->flash('fail', 'Payment method not found');

                        return redirect()->route('manage-orders.index');
                    }

                    $slug = $payment_gateway->slug;
                    if (in_array($slug, PaymentGateway::$required_bank_gateways)) {
                        AppPaymentBank::query()->create([
                            'payment_gateway_id' => $order->extra_data['payment_gateway_id'],
                            'account_number' => $order->extra_data['account_number'],
                            'bank_name' => $order->extra_data['bank_name'],
                            'country_id' => $order->extra_data['country_id'],
                            'currency_id' => $order->extra_data['currency_id'],
                            'swift_code' => $order->extra_data['swift_code'] ?? null,
                            'iban' => $order->extra_data['iban'] ?? null,
                            'beneficiary_name' => $order->extra_data['beneficiary_name'],
                            'application_id' => $user->application_id,
                            'bank_statement' => $order->extra_data['bank_statement'] ?? null
                        ]);
                    } else {
                        AppPaymentGateway::query()->updateOrCreate([
                            'application_id' => $user->application_id,
                            'payment_gateway_id' => $payment_gateway_id,
                        ], [
                            'account_number' => $order->extra_data['account_number'],
                        ]);
                    }

                    try {
                        $department_mail = Role::getRoleDepartmentEmail($order->role->name);

                        $mail = Mail::to($user->email);
                        if ($department_mail) {
                            $mail->bcc($department_mail);
                        }

                        $mail->send(new ApprovalFinancialInformation($order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
            }
        } elseif ($order->status != '-1' && $request['status'] == '-1') {
            switch ($order->orderType->key) {
                case 'documents_verification':
                    $application = $order->application;

                    $profile_strength = json_decode($application->profile_strength, true);
                    $profile_strength['documents'][$order->user_id] = '0';
                    $application->update([
                        'completed' => '0',
                        'approved' => '0',
                        'profile_strength' => json_encode($profile_strength)
                    ]);

                    break;
                case 'complete_ib_offer':
                    $application = $order->application;

                    $profile_strength = json_decode($application->profile_strength, true);
                    $profile_strength['ib_offer'] = '0';
                    $application->update([
                        'approved' => '1',
                        'completed' => '1',
                        'profile_strength' => json_encode($profile_strength)
                    ]);

                    break;
                case 'application_verification':
                    $application = Application::find($order->application_id);
                    $old_profile_strength = $application->profile_strength;
                    $old_profile_strength = json_decode($old_profile_strength, true);

                    $app_users = $application->user()->get();
                    $new_profile_strength = $old_profile_strength;
                    foreach ($new_profile_strength as $s_feild => $s_value) {
                        if (is_array($s_value)) {
                            $new_profile_strength[$s_feild] = [];
                            foreach ($app_users as $user) {
                                $new_profile_strength[$s_feild][$user->id] = $request->exists("{$s_feild}_{$user->id}") ? '1' : '0.5';
                            }
                        } else {
                            if ($s_feild != 'ib_offer') {
                                $new_profile_strength[$s_feild] = $request->exists($s_feild) ? '1' : '0.5';
                            }
                        }
                    }

                    if ($new_profile_strength == $old_profile_strength) {
                        $application->approved = '-1';
                    } else {
                        $application->approved = '0';
                        $application->completed = '0';

                        // update if not the same
                        if (!empty($new_profile_strength)) {
                            $application->profile_strength = json_encode($new_profile_strength);
                        }
                    }

                    $application->save();

                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectAccountApplication($user_order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'update_profile_information':
                    $tableNames = [
                        'profile_information',
                        'user_documents',
                        'source_of_income',
                        'politically_person'
                    ];

                    TemporaryData::query()
                        ->where('order_id', $order->id)
                        ->where('user_id', $order->user_id)
                        ->where('application_id', $order->application_id)
                        ->whereIn('table_name', $tableNames)
                        ->delete();

                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectUpdateProfileInformation($user_order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'update_profile_documents':
                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectUpdateProfileDocument($user_order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'open_a_real_account':
                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectOpenMtAccount($user_order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'update_account_leverage':
                case 'request_dynamic_leverage':
                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectUpdateAccountLeverage($user_order, $request['comment'], $user_locale));
                        }

                        // send to customer service
                        if ($notify_roles) {
                            Mail::to($notify_roles)
                                ->locale($user_locale)
                                ->send(new RejectUpdateAccountLeverageCs($user_full_name, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_new_instrument':
                    $notification_emails = Role::query()->whereIn('name', ['jr-customer-service', 'partnership-product'])
                        ->whereNotNull('department_email')->groupBy('department_email')
                        ->pluck('department_email')->toArray();

                    try {
                        if ($request['send_mail']) {
                            Mail::to($user_order->email)
                                ->locale($user_locale)
                                ->send(new RejectRequestInstrument($user_order, $request['comment'], $user_locale));
                        }

                        if ($notification_emails) {
                            Mail::to($notification_emails)
                                ->send(new NotifyRejectRequest($order, $auth_user, $request['comment']));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_new_report':
                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new RejectRequestReport($user_order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_open_mam_account':
                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new RejectRequestMamAccount($user_order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;

                case 'request_mam_attach':
                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new AdminRejectClientAttach($user_order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'request_mam_detach':
                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new RejectRequestDetach($user_order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }
                case 'g2p_card_request':
                    $user = $order->user;

                    $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);
                    $user_locale = $user->language->abbreviation ?? 'en';

                    try {
                        $mail = Mail::to($user->email)->locale($user_locale);
                        if ($account_manager) {
                            $mail->cc($account_manager);
                        }
                        $mail->send(new RejectRequestCard($order, $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'compliance_review':
                    $order->application->approved = '0';
                    $order->application->completed = '0';
                    $order->application->save();

                    try {
                        Mail::to($user_order->email)
                            ->locale($user_locale)
                            ->send(new JoComplianceRejectApplication($user_order, $request['comment'], $user_locale));
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'become_sophisticated':
                case 'become_wholesale':
                    $user = $order->user;
                    $account_manager = $user->getAccountManager($user->application_id);
                    $user_locale = $user->language->abbreviation ?? 'en';

                    $mail = Mail::to($user->email)->locale($user_locale);
                    if ($account_manager) {
                        $mail->bcc($account_manager->email);
                    }
                    if ($order->orderType->key == 'become_sophisticated') {
                        $user->application->userEligibility()->whereHas('asicQuestion', function ($a) {
                            $a->where('type', AsicQuestion::WHOLESALE);
                        })->delete();

                        $trial = $user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first();
                        $trial->pass = null;
                        $trial->changed_at = null;
                        $trial->save();

                        // delete documents
                        $user->userDocument()->whereIn('type', UserDocument::$sophisticated_documents)->delete();

                        $mail->send(new RejectExtraDocumentOrder($user, 'sophisticated', $request['comment'], $user_locale));
                    } elseif ($order->orderType->key == 'become_wholesale') {
                        $mail->send(new RejectBecomeWholesale($user, $request['comment']));
                        $user->userDocument()->whereIn('type', UserDocument::$wholesale_documents)->delete();
                    }

                    break;

                case 'swap_free':
                    try {
                        if ($request['send_mail']) {
                            $user = $order->user;
                            $department_mail = Role::getRoleDepartmentEmail($order->role->name);

                            // notify user for order approval
                            $mail = Mail::to($user->email);
                            if ($department_mail) {
                                $mail->bcc($department_mail);
                            }
                            $mail->send(new RejectSwapFreeRequest($order, $request['comment'], $user_locale));
                        }
                    } catch (Throwable $e) {
                        report_error(['table_name' => 'orders'], $e);
                    }

                    break;
                case 'cliq_verification_request':
                    break;

                case 'verify_financial_information':
                    $user = $order->user;
                    $department_mail = Role::getRoleDepartmentEmail($order->role->name);

                    $mail = Mail::to($user->email);
                    if ($department_mail) {
                        $mail->bcc($department_mail);
                    }

                    $mail->send(new RejectFinancialInformation($order, $request['comment'], $user_locale));

                    break;
            }
        }

        if ($request->suspend_account) {
            try {
                Mail::to($user_order->email)
                    ->locale($user_locale)
                    ->send(new ApplicationSuspended($user_order, $request['comment'], $user_locale));
            } catch (Throwable $e) {
                report_error(['table_name' => 'orders'], $e);
            }

            SuspendedApplication::updateOrCreate([
                'application_id' => $order->application->id,
            ]);
        }

        if ($request->referral_links_config) {
            ReferralLinksConfig::query()->updateOrCreate([
                'application_id' => $order->application->id,
            ], [
                'type' => $request->referral_links_config,
            ]);
        }

        if ($status && $status == 'success') {
            $order->status = $request['status'];
            $request->session()->flash('success', trans('content.updated_successfully'));
        } elseif ($status && $status != 'success') {
            $request->session()->flash('fail', $status_message ?? trans('content.failed'));
        }

        $order->extra_data = $extra_data;
        $order->role_id = $request['role_id'];
        $order->comment = rip_tags($request['comment']);
        $order->executed_by = $auth_user->id;
        $order->email_tag_id = $request['key'] != 'other' ? $request['key'] : null;
        $order->save();

        if (isset($request->role_id) && $order->wasChanged('role_id')) {
            try {
                $newAssignEmail = Role::where('id', $request->role_id)
                    ->whereNotNull('department_email')
                    ->value('department_email');

                if ($newAssignEmail) {
                    Mail::to($newAssignEmail)->send(new NotifyActionAssignUpdate($order));
                }
            } catch (Throwable $e) {
                report_error(['table_name' => 'orders'], $e);
            }
        }

        if ($order->status == '1' && $order->application->isEligibleForManaf()) {
            if (in_array($order->orderType->key, ['application_verification'])) {
                $method = 'insert';
            } elseif (in_array($order->orderType->key, ['update_profile_information'])) {
                $method = 'update';
            }

            UserProfileInformationUpdated::dispatch($order->application);

            if (isset($method)) {
                $this->integrationWithManaf(
                    class: Customers::class,
                    object: $order->application,
                    method: $method,
                    determine_by_method: true
                );
            }
        }

        return redirect()->route('manage-orders.index');
    }

    public function destroy(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $auth_user = $this->user;

        $check_app_auth = $order->hasAccess($auth_user);
        if (!$check_app_auth || $order->status != '0') {
            abort(403);
        }

        $order->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getEmailOrderType(Request $request)
    {
        $types = OrderType::query()->pluck('name', 'id')->toArray();
        $email_sub_order = EmailTagSubType::query()->where('email_tag_id', $request->email_id)->first();

        return response()->json(['types' => $types, 'email_sub_order' => $email_sub_order]);
    }

    public function getUserOrderDetails($id)
    {
        $user = User::query()
            ->with('userExtra', 'application')
            ->findOrFail($id);

        $genders = Gender::getGenders();
        $userTitles = UserTitle::getTitles();
        $maritalStatuses = MaritalStatus::getStatuses();

        $page = view('templates.crm.partials.user_order_personal_details', compact('user', 'genders', 'maritalStatuses', 'userTitles'))->render();

        return response()->json(['page' => $page]);
    }

    private function approveApplication($app_id)
    {
        $application = Application::findOrFail($app_id);

        abort_if(!Application::isMyApplication($app_id), 403);

        $application->approved = $application->completed;
        $application->save();

        IngotAeRegistration::createNewRegistration($application);

        UserApplicationApproved::dispatch($application);
    }

    private function openRealMtAccount(Request $request, Order $order): array
    {
        $extra_data = $order->extra_data;
        $user_order = $order->user;
        $user_locale = $user_order->language->abbreviation ?? 'en';
        $application_id = $order->application_id;
        $auth_user = $this->user;
        $leadSource = $user_order->application->getLeadSource();

        $mt_group_id = $request->get('agnet_mt_group') ?? $extra_data['mt_group_id'];
        $metatrader_password = $extra_data['password'];
        $send_reports = $extra_data['send_reports'] ?? 0;
        $account_type = 'real';

        $mt_group_details = MtGroup::query()->active()
            ->where('id', $mt_group_id)
            ->where('account_type', $account_type)
            ->with(['currency', 'tradingPlatform'])
            ->withAggregate('tradingServer', 'prefix')
            ->withAggregate('tradingServer', 'name')
            ->first();

        if (!$mt_group_details) {
            return [
                'status' => 'failed',
                'status_message' => 'MT group not found'
            ];
        }

        $groupNumber = $mt_group_details->name;
        $groupCurrencyId = $mt_group_details->currency_id;
        $platformName = $mt_group_details->tradingPlatform->name;
        $platformId = $mt_group_details->trading_platform_id;
        $group_cashback = $mt_group_details->cashback;
        $leverage = ($request['leverage'] ?? $mt_group_details->default_leverage) ?? 100;

        $agent = $num_code = null;
        if ($parent_app_id = $user_order->application->isBelongsToAgentApp()) {
            if ($mt_group_details->mt_account_id && $mt_group_details->mtAccount) {
                // check if the agent has dedicated mt group
                $agent = $mt_group_details->mtAccount->login;
                $num_code = $mt_group_details?->ib_code ?? null;
            } else {
                // we retrieve the first point of the agent event they have multiple
                // check if the agent has shared groups
                $agent = MtAccount::activeAccount()
                    ->where('application_id', $parent_app_id)
                    ->whereHas('mtGroupShareds', function ($s) use ($mt_group_details) {
                        $s->where('mt_group_id', $mt_group_details->id);
                    })
                    ->pluck('login')
                    ->first();
            }

            // if there is no agent detected, we will check ib code
            if (!$agent) {
                $app_available_offer = AppAvailableOffer::query()->where('application_id', $user_order->application->id)
                    ->with([
                        'appOffer.application',
                        'appOfferScenarioGroup.appOffer.application',
                    ])
                    ->first();

                if ($app_available_offer) {
                    // single link
                    if ($app_available_offer->appOffer) {
                        $agent = $app_available_offer->appOffer?->application?->activeIbCode($platformId)?->first()?->code;
                    }

                    // multiple link
                    if ($app_available_offer->appOfferScenarioGroup?->appOffer) {
                        $agent = $app_available_offer->appOfferScenarioGroup->appOffer?->application?->activeIbCode($platformId)?->first()?->code;
                    }
                }
            }
        }

        $login = MtAccount::generateNewMetatraderLogin(
            [
                'platform' => $platformName,
                'agent' => $agent,
                'user' => $user_order,
                'num_code' => $num_code
            ],
            prefix: $mt_group_details->trading_server_prefix,
            trading_serve_name: $mt_group_details->trading_server_name
        );

        $inv_password = random_password();
        $phone_password = random_password();

        $account_data = [
            'application_id' => $application_id,
            'name' => $user_order->getEnglishUserName(),
            'phone' => $user_order->getUserPhone() ?? '',
            'address' => $user_order->getUserAddress() ?? '',
            'city' => $user_order->getUserCity() ?? '',
            'country' => $user_order->getUserCountry() ?? '',
            'email' => $user_order->email,
            'agent' => $group_cashback ? $login : $agent,
            'group' => $groupNumber,
            'metatrader_password' => $metatrader_password,
            'phone_password' => $phone_password,
            'investor_password' => $inv_password,
            'leverage' => $leverage,
            'ip_address' => ip_address() ?? '',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'send_reports' => $send_reports ?? 0,
            'deposit_amount' => 0,
            'state' => '',
            'zip' => '',
            'status' => '',
            'comment' => '',
            'language' => '',
            'company' => $user_order->application->company?->lei_number ?? '',
            'lead_source' => $user_order->application->affiliateWebsite->name ?: '',
            'login' => $login,
        ];

        switch (strtoupper($platformName)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $real_acc = $meta_trader->createRealAccount($account_data, $mt_group_details);
        $real_acc = json_decode((string) $real_acc, true);

        if ($real_acc['status'] == 'success') {
            $login = $real_acc['data']['Login'];

            // add a new account
            $new_account = MtAccount::insertNewMtAccount($account_type, [
                'login' => $login,
                'application_id' => $application_id,
                'mt_group_id' => $mt_group_id,
                'send_reports' => $send_reports ?: 0,
            ]);

            # Cellxpert create affiliate
            CellxpertAccount::createMtAccount($new_account);

            // convert the app to individual if it was a demo
            if (Application::isAppType('demo', $user_order)) {
                $app_types = AppType::query()->where('name', 'individual')->first();
                Application::query()->where('id', $application_id)->update(['app_type_id' => $app_types->id]);
            }

            if ($user_order->can('auth-wallet')) {
                // add wallet
                $user_app_wallet = AppWallet::query()->where('application_id', $application_id)->first();
                if (!$user_app_wallet) {
                    AppWallet::query()->create([
                        'balance' => '00.00',
                        'application_id' => $application_id,
                        'currency_id' => $groupCurrencyId,
                    ]);
                }
            }

            // store the document if exists
            if (array_key_exists('upload_document', $extra_data)) {
                $type = 'others';
                UserDocument::query()->create([
                    'type' => $type,
                    'document_type_id' => DocumentType::query()->where('key', $type)->value('id'),
                    'path' => $extra_data['upload_document'],
                    'user_id' => $order->user_id,
                ]);
            }

            try {
                if ($request['send_mail']) {
                    $account_data = [
                        'user_name' => $user_order->getUserHolderName(),
                        'login' => $login,
                        'password' => $metatrader_password,
                        'investor_password' => $inv_password,
                        'source' => $leadSource,
                    ];

                    Mail::to($user_order->email)
                        ->when(array_key_exists('is_requested_from_agent', $extra_data) && $extra_data['is_requested_from_agent'] && !is_local_env(), function ($mail) {
                            $mail->bcc([
                                'kardo.rudaw@gmail.com',
                                'cxsupport@ingotbrokers.com'
                            ]);
                        })
                        ->locale($user_locale)
                        ->send(new ApproveOpenMtAccount($account_data, $user_locale));
                }
            } catch (Throwable $e) {
                report_error(['table_name' => 'orders'], $e);
            }
        } else {
            try {
                $status_message = $real_acc['message'] ?? null;
                $debug = $real_acc['errors'] ?? [];

                $status = 'failed';
                $comment = "Im Trying to approve a open an account order request, order ID is {$order->id}, account number is {$login}, but it fails";

                report_error(['table_name' => 'mt_accounts', 'comment' => $comment, 'debug' => json_encode($debug ?? [])]);

                Session::flash('debug', $debug);

                // send an email to CS
                $cs_role = Role::roleAffiliateBased('jr-customer-service');
                if ($cs_role->department_email) {
                    Mail::to($cs_role->department_email)->locale('en')->send(new NotifyOpenMtAccountIssue(
                        userObj: $auth_user,
                        lang: 'en',
                        error_msg: $status_message,
                        debug: $debug,
                        group_obj: $mt_group_details,
                        comment: $comment
                    ));
                }
            } catch (Throwable $e) {
                report_error(['table_name' => 'orders'], $e);
            }
        }

        return [
            'status' => $status ?? 'success',
            'status_message' => $status_message ?? null,
        ];
    }
}
