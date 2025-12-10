<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MtGroupAllowLeverageOptions;
use App\Helpers\CacheHelper;
use App\Mail\ApproveUpdateAccountLeverage;
use Exception;
use App\Models\Role;
use App\Models\Order;
use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\AppWallet;
use App\Models\MtAccount;
use App\Models\OrderType;
use App\Helpers\MailHelper;
use App\Models\AccountForm;
use App\Models\Application;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Mail\MTPasswordReset;
use App\Models\MtGroupShared;
use App\Rules\StrongPassword;
use App\Models\PaymentGateway;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use App\Models\TradingPlatform;
use App\Models\TransactionType;
use Illuminate\Validation\Rule;
use App\Models\OfferAccountType;
use App\Models\AppAvailableGroup;
use App\Models\AppAvailableOffer;
use App\Helpers\LeadsAssignHelper;
use App\Libraries\Manaf\Customers;
use App\Models\MtAgentRestriction;
use Illuminate\Support\Collection;
use App\Mail\MembersChangeLeverage;
use Illuminate\Support\Facades\Mail;
use App\Mail\MembersStoreDemoAccount;
use App\Mail\MembersStoreRealAccount;
use App\Models\CommissionTransaction;
use App\Helpers\ArrayPaginationHelper;
use App\Mail\NotifyOpenMtAccountIssue;
use Illuminate\Support\Facades\Validator;
use App\Helpers\PlatformConfigurationsHelper;
use App\Models\Cellxpert\Account as CellxpertAccount;
use Throwable;

class UserMtAccountController extends MtAccountManagementController
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function storeMtPassword(Request $request)
    {
        $user = $this->user;

        $client = false;

        if (in_array($user->role->name, Role::$client_roles)) {
            $client = true;
            $user_mt_group_ids = $user->application->mtAccount()->activeAccount()->pluck('id', 'mt_group_id')->toArray();

            $mt_group_ids = MtGroup::query()->whereIn('id', array_keys($user_mt_group_ids))->pluck('id')->toArray();

            $user_mt_account_ids = $user->application->mtAccount()->activeAccount()->whereIn('mt_group_id', $mt_group_ids)->pluck('id')->toArray();
        } else {
            $user_mt_account_ids = MtAccount::query()
                ->whereHas('application', function ($a) {
                    $a->userApplications();
                })
                ->pluck('id')
                ->toArray();
        }

        $validator = Validator::make($request->all(), [
            'metatrader_password' => [
                'required',
                'string',
                'min:8', 'max:15',
                new StrongPassword(),
            ],
            'password_type' => [
                'required',
            ],
            'metatrader_id' => ['required', 'in:' . implode(',', (array) $user_mt_account_ids)],
        ]);

        if ($validator->passes()) {
            $notify = $request->get('notify');
            $metatrader_password = $request->get('metatrader_password');
            $password_type = $request->get('password_type');
            $metatrader_id = $request->get('metatrader_id');
            $language = $request->get('language');

            // get platform type
            $mt_account_details = MtAccount::query()
            ->where('id', $metatrader_id)
            ->with([
                'mtGroup.tradingPlatform:id,name',
                'application.mainUser.language',
                'application.affiliateWebsite:id,name',
            ])
            ->first();

            $login = $mt_account_details->login;
            $platform = $mt_account_details->mtGroup->tradingPlatform->name;
            $mtGroup = $mt_account_details->mtGroup;
            $affiliate_website_id = $mt_account_details->application->affiliate_website_id;
            $affiliate_website_name = $mt_account_details->application->affiliateWebsite->name;

            $application = $mt_account_details->application;
            $client_user = $application->mainUser;
            $client_name = $client_user->full_name;

            switch (strtoupper($platform)) {
                case 'MT4':
                    $meta_trader = new MetaTrader4();

                    break;
                case 'MT5':
                    $meta_trader = new MetaTrader5();

                    break;
            }

            $update_password = $meta_trader->updateAccountPassword([
                'login' => $login,
                'password' => $metatrader_password,
                'type' => $password_type,
            ], $mtGroup);

            $update_password = json_decode($update_password, true);
            if ($update_password['status'] == 'success') {
                if ($client || $notify == 'true') {
                    // create order
                    $role = Role::assigneeBasedWorkflow('order', 'update_mt_password', $affiliate_website_id);

                    Order::query()->create([
                        'user_id' => $user->id,
                        'application_id' => $user->application_id,
                        'role_id' => $role->id,
                        'ip_address' => ip_address(),
                        'order_type_id' => OrderType::query()->where('key', 'update_mt_password')->value('id'),
                        'status' => Order::STATUS_APPROVED,
                        'mt_account_id' => $mt_account_details->id,
                        'executed_by' => auth()->user()?->id,
                    ]);

                    // because admin and client change from here
                    $userLocale = ($language ? $language : $client_user->language->abbreviation) ?? 'en';

                    try {
                        $notify_roles = Role::notificationListBasedWorkflow(
                            category: 'order',
                            type: 'update_mt_password',
                            affiliate_website_id: $affiliate_website_id
                        );

                        Mail::to($client_user->email)
                            ->bcc($notify_roles)
                            ->locale($userLocale)
                            ->send(new MTPasswordReset(
                                $client,
                                $client_name,
                                $metatrader_password,
                                $login,
                                $client_user,
                                $userLocale,
                                $password_type,
                                $affiliate_website_name
                            ));
                    } catch (Throwable $e) {
                    }
                }

                return response(['success' => trans('content.mt_password_changed_successfully', [], $language)]);
            } else {
                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'mt_accounts',
                    'error' => $update_password['message'] ?? '',
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                ]);

                return response([
                    'error' => trans('content.mt_password_cant_change', [], $language)
                ], 400);
            }
        }

        return response(['validation_error' => $validator->errors()]);
    }

    public function realAccount()
    {
        $user = $this->user;

        abort_if(!$user->can('auth-open-trading-account'), 401);

        $currencies = [];

        $user->loadMissing([
            'application.mainAppWallet',
        ]);

        $max_real_accounts = MtAccount::getMaxRealAccounts();

        $real_accounts_count = MtAccount::query()->activeAccount()->realAccounts()->where('application_id', $user->application_id)->count();

        $trading_platforms = TradingPlatform::getUserAvailablePlatforms(account_type: 'real');

        $app_wallet = $user->application->mainAppWallet;

        if ($user->can('auth-wallet') && !$app_wallet) {
            $available_currencies = OfferAccountType::distinct()
                ->select('currencies')->where('affiliate_website_id', $user->application->affiliate_website_id)
                ->where(function ($u) use ($user) {
                    $u->whereJsonContains('authorized_regions', (string) $user->country_id)->orWhereJsonContains('authorized_regions', ['all']);
                })->pluck('currencies')->toArray();

            $curr_ids = [];
            foreach ($available_currencies as $curr) {
                $curr_ids = array_merge($curr_ids, json_decode($curr));
            }

            $currencies = Currency::query()
                ->when($curr_ids, function ($q) use ($curr_ids) {
                    return $q->whereIn('id', $curr_ids);
                })
                ->where('is_walletable', '1')->get();

            $currencies = Currency::getTranslatedContent($currencies, session('locale'));
        }

        $ingot_forms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => [
                'leverage-change-terms',
                'leverage-acknowledgement',
                'dynamic-leverage-terms-and-conditions',
                'terms-and-conditions-cashback-promotion',
            ]],
            'where_json_contains' => ['countries' => ['all', $user->country_id]],
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('file', 'key')->toArray();

        return view('templates.crm.members.open-real-account', compact('user', 'trading_platforms', 'currencies', 'real_accounts_count', 'max_real_accounts', 'ingot_forms'));
    }

    public function storeRealAccount(Request $request)
    {
        $user = $this->user;
        $account_type = 'real';
        $agent = $executionType = $ibCode = $num_code = null;
        $leverages_list = [];

        // get request data
        $platform = $request->get('trading_platform');
        $group = $request->get('group');
        $metatrader_password = $request->get('metatrader_password');
        $send_reports = $request->get('send_reports');
        $wallet_currency = $request->get('wallet_currency');
        $leverage = $request->get('leverage');

        $realAccountsCount = MtAccount::query()
            ->activeAccount()
            ->where('application_id', $user->application_id)
            ->whereHas('mtGroup', function ($g) use ($account_type) {
                $g->where('account_type', $account_type);
            })
            ->count();

        abort_if(!$user->can('auth-open-trading-account') && $realAccountsCount < MtAccount::getMaxRealAccounts(), 401);

        $av_mt_group_numbers = MtGroup::query()
            ->where('account_type', $account_type)
            ->where('trading_platform_id', $platform)
            ->where('affiliate_website_id', $user->application->affiliate_website_id)
            ->pluck('id')
            ->toArray();

        $groupDetails = MtGroup::query()
            ->where([
                'id' => $group,
                'trading_platform_id' => $platform,
                'account_type' => $account_type,
            ])
            ->with([
                'tradingPlatform',
                'affiliateWebsite' ,
                'tradingServer.configs'
            ])
            ->withAggregate('tradingServer', 'prefix')
            ->withAggregate('tradingServer', 'name')
            ->first();

        $account_type_name = $user->application->appType->name;

        if ($group && $platform) {
            $mtGroupLvg = MtGroup::query()
                ->where('id', $group)
                ->where('account_type', $account_type)
                ->where('trading_platform_id', $platform)
                ->where('allow_leverage_on_reg', '1')
                ->first();

            if ($mtGroupLvg) {
                $leverages_list = $mtGroupLvg->leverages;
            }
        }

        $this->validate(request(), [
            'trading_platform' => 'required|numeric|exists:trading_platforms,id,deleted_at,NULL',
            'group' => 'required|in:' . implode(',', (array) $av_mt_group_numbers),
            'metatrader_password' => [
                'required',
                'string',
                'min:8', 'max:15',
                new StrongPassword(),
            ],
            'wallet_currency' => [
                'numeric',
                Rule::requiredIf(function () use ($account_type_name, $user) {
                    return $account_type_name == 'demo' && $user->can('auth-wallet') && !$user->can('access-app-wallet');
                }),
            ],
            'leverage' => [
                'nullable',
                'in:' . implode(',', (array) $leverages_list),
                Rule::requiredIf(function () use ($leverages_list) {
                    return count((array) $leverages_list) > 0;
                }),
            ],
            'confirm' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation');
                }),
            ],
            'confirm_lvg' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation');
                }),
            ],
            'confirm_cond' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation');
                }),
            ],
            'upload_document' => [
                'nullable',
                'file',
                'mimes:jpeg,png,jpg,gif,pdf',
                'max:12288',
                Rule::requiredIf(function () use ($groupDetails) {
                    return $groupDetails?->upload_document == '1';
                }),
            ],
            'send_reports' => 'nullable|boolean',
            'terms_conditions_cashback_promotion' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation') && site_config('show_confirmation_cashback_promotion') == 'true';
                }),
            ],
        ]);

        if (!MtAgentRestriction::isAuthorized('open_trading_account', $user, ['mt_group' => $groupDetails->id])['authorized']) {
            $request->session()->flash('fail', trans('content.contact_with_agent_restricted_note'));

            return back();
        }

        // if the limit enabled to the group, users will not be able to open a new account
        if ($groupDetails->limit_account_count == '1'
            && $user->application->realMtAccount()->where('mt_group_id', $groupDetails->id)->exists()) {
            $request->session()->flash('fail', trans('content.limit_mt_opening_acount_note'));

            return back();
        }

        $platformName = $groupDetails->tradingPlatform->name;
        $executionType = $groupDetails->execution_type;
        $groupCashback = $groupDetails->cashback;
        $leverage ??= $groupDetails->default_leverage;

        if ($groupDetails->mt_account_id && $groupDetails->mtAccount) {
            $agent = $groupDetails->mtAccount?->login;
            $num_code = $groupDetails?->ib_code ?? null;
        } elseif ($parent_app_id = $user->application->isBelongsToAgentApp()) {
            // we retrieve the first point of the agent event they have multiple
            $agent = MtAccount::activeAccount()
                ->where('application_id', $parent_app_id)
                ->whereHas('mtGroupShareds', function ($s) use ($groupDetails) {
                    $s->where('mt_group_id', $groupDetails->id);
                })->pluck('login')->first();
        }

        if (!$agent) {
            $app_available_offer = AppAvailableOffer::query()->where('application_id', $user->application_id)->with([
                'appOffer.application',
                'appOfferScenarioGroup.appOffer.application',
            ])->first();

            if ($app_available_offer) {
                // single link
                if ($app_available_offer->appOffer) {
                    $ibCode = $app_available_offer->appOffer->application?->activeIbCode($platform)?->first()?->code;
                }

                // multiple link
                if ($app_available_offer->appOfferScenarioGroup?->appOffer) {
                    $ibCode = $app_available_offer->appOfferScenarioGroup->appOffer->application?->activeIbCode($platform)?->first()?->code;
                }
            }
        }

        $role = Role::assigneeBasedWorkflow('order', 'open_a_real_account', $user->application->affiliate_website_id);

        // append to request $platformName
        $request->request->add([
            'platform_name' => $platformName,
            'mt_group_id' => $groupDetails->id,
            'role_id' => $role->id,
        ]);

        if ($executionType && $executionType == 'request') {
            $this->storeRealAccountPendingOrder($request);

            return back();
        } else {
            // generate a login
            $login = MtAccount::generateNewMetatraderLogin(
                [
                    'platform' => $platformName,
                    'agent' => $agent ?? $ibCode,
                    'num_code' => $num_code
                ],
                prefix: $groupDetails->trading_server_prefix,
                trading_serve_name: $groupDetails->trading_server_name,
            );

            $inv_password = random_password();
            $phone_password = random_password();

            switch (strtoupper($platformName)) {
                case 'MT4':
                    $meta_trader = new MetaTrader4();

                    break;
                case 'MT5':
                    $meta_trader = new MetaTrader5();

                    break;
            }

            $real_acc = $meta_trader->createRealAccount([
                'application_id' => $user->application_id,
                'name' => $user->getEnglishUserName(),
                'phone' => $user->getUserPhone(),
                'address' => $user->getUserAddress() ?? '',
                'city' => $user->getUserCity() ?? '',
                'country' => $user->getUserCountry(),
                'email' => $user->email,
                'agent' => $groupCashback ? $login : $agent,
                'group' => $groupDetails->name,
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
                'company' => $user->application->company?->lei_number ?? '',
                'comment' => !$agent ? ($ibCode ? ('Referred By IB Code: ' . $ibCode) : '') : '',
                'language' => '',
                'lead_source' => $user->application->getLeadSource() ?? null,
                'login' => $login,
            ], $groupDetails);

            $real_acc = json_decode((string) $real_acc, true);

            if ($real_acc['status'] == 'success') {
                $login = $real_acc['data']['Login'];

                if ($user->can('access-jsc-regulation') && !$user->application->appMtWallet) {
                    $walletGroup = MtGroup::query()
                        ->where('account_type', 'wallet')
                        ->where('trading_server_id', $groupDetails->trading_server_id)
                        ->with([
                            'tradingPlatform:id,name',
                            'mtAccount:id,login',
                        ])
                        ->first();

                    if ($walletGroup) {
                        $wallet_account = MtAccount::createUserMtAccount($user, $walletGroup, mt_login: $login);
                        $wallet_account = json_decode((string) $wallet_account, true);
                        if ($wallet_account['status'] == 'success') {
                            $wallet_no = $wallet_account['data']['login'];

                            // add a new account
                            $mt_wallet = MtAccount::insertNewMtAccount('wallet', [
                                'login' => $wallet_no,
                                'application_id' => $user->application_id,
                                'mt_group_id' => $walletGroup->id,
                                'send_reports' => 1,
                            ]);

                            if ($mt_wallet->application->isEligibleForManaf()) {
                                $this->integrationWithManaf(
                                    class: Customers::class,
                                    object: $mt_wallet,
                                    method: 'addspecificaccounttypesbyaccountnumber',
                                    determine_by_method: true
                                );
                            }
                        } else {
                            $comment = "The client is trying to open a new wallet account #{$login} but it fails";

                            ErrorLog::query()->create([
                                'user_id' => $user->id,
                                'application_id' => $user->application_id,
                                'table_name' => 'mt_accounts',
                                'error' => $wallet_account['message'] ?? 'MT wallet not created!',
                                'debug' => json_encode($wallet_account['errors'] ?? []),
                                'ip_address' => ip_address(),
                                'request' => json_encode($request->request->all()),
                                'comment' => $comment,
                            ]);
                        }
                    }
                }

                // add a new account
                $new_account = MtAccount::insertNewMtAccount($account_type, [
                    'login' => $login,
                    'application_id' => $user->application_id,
                    'mt_group_id' => $groupDetails->id,
                    'send_reports' => $send_reports ?: 0,
                ]);

                # Cellxpert create affiliate
                CellxpertAccount::createMtAccount($new_account);

                # assign lead to retention
                LeadsAssignHelper::autoAssignRetention(
                    $user->application_id,
                    $user->country_id,
                    $user->application->app_type_id,
                    $user->citizenship_id,
                    $user->pref_lang
                );

                // create new order
                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'role_id' => $role->id,
                    'ip_address' => ip_address(),
                    'order_type_id' => OrderType::query()->where('key', 'open_a_real_account')->value('id'),
                    'status' => Order::STATUS_APPROVED,
                    'mt_account_id' => $new_account->id,
                    'executed_by' => auth()->user()?->id,
                    'extra_data' => [
                        'leverage' => $leverage,
                    ],
                ]);

                // convert the app to individual if it was a demo
                if ($wallet_currency) {
                    // add wallet
                    AppWallet::query()->create([
                        'balance' => '0',
                        'application_id' => $user->application_id,
                        'currency_id' => $request->get('wallet_currency'),
                    ]);
                }

                // update to individual account if demo
                if (Application::isAppType('demo', $user)) {
                    $app_types = AppType::query()->where('name', 'individual')->first();
                    if ($app_types) {
                        Application::query()->where('id', $user->application_id)->update(['app_type_id' => $app_types->id]);
                    }
                }

                try {
                    // get server name
                    $server_name = null;
                    $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($groupDetails, $groupDetails->affiliateWebsite->name ?? null);
                    if (array_key_exists('SERVER_NAME', $trading_platform_config)) {
                        $server_name = $trading_platform_config['SERVER_NAME'];
                    }

                    // send email to client
                    Mail::to($user->email)->locale(locale())->bcc('info@ingotbrokers.com')->send(new MembersStoreRealAccount([
                        'login' => $login,
                        'password' => $metatrader_password,
                        'inv_password' => $inv_password,
                        'mt_group_name' => $groupDetails->display_name,
                        'platform_name' => $platformName,
                        'server_name' => $server_name,

                    ], $user));

                    MailHelper::sendOrderNotification($order);
                } catch (Throwable $e) {
                }

                if ($new_account->application->isEligibleForManaf()) {
                    // check count of real mt accounts for this user application
                    $real_mt_accounts = MtAccount::query()
                        ->where('application_id', $new_account->application_id)
                        ->realAccounts()
                        ->activeAccount()
                        ->count();

                    // set attribute counts
                    $new_account->setAttribute('real_mt_accounts_count', $real_mt_accounts);

                    // store real account
                    $this->integrationWithManaf(
                        class: Customers::class,
                        object: $new_account,
                        method: 'addspecificaccounttypesbyaccountnumber',
                        determine_by_method: true
                    );
                }

                if ($user->can('access_deposit_account')) {
                    $request->session()->flash('success', trans('content.real_account_created_successfully', ['DEPOSIT_URL' => route('deposit-fund')]));
                } else {
                    $request->session()->flash('success', trans('content.real_account_created_successfully_without_deposit'));
                }

                if (has_mobile_token()) {
                    return back();
                }

                return redirect()->route('view-accounts');
            } else {
                $comment = "The client is trying to open a new trading account with #{$login}, but it fails";

                $error_msg = $real_acc['message'] ?? null;
                $debug = $real_acc['errors'] ?? [];

                if ($real_acc && array_key_exists('message', $real_acc)) {
                    $this->storeRealAccountPendingOrder($request);
                } else {
                    $request->session()->flash('fail', trans('content.cant_create_an_account'));
                }

                ErrorLog::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'table_name' => 'mt_accounts',
                    'error' => $error_msg,
                    'debug' => json_encode($debug),
                    'ip_address' => ip_address(),
                    'request' => json_encode($request->request->all()),
                    'comment' => $comment,
                ]);

                try {
                    // send an email to CS
                    $cs_role = Role::roleAffiliateBased('jr-customer-service');
                    if ($cs_role->department_email) {
                        Mail::to($cs_role->department_email)
                            ->locale('en')
                            ->send(new NotifyOpenMtAccountIssue(
                                userObj: $user,
                                lang: 'en',
                                error_msg: $error_msg,
                                debug: $debug,
                                group_obj: $groupDetails,
                                comment: $comment
                            ));
                    }
                } catch (Throwable $e) {
                }

                return back();
            }
        }
    }

    private function storeRealAccountPendingOrder($request): bool
    {
        $user = $this->user;

        $file_name = null;

        if ($request->hasFile('upload_document')) {
            $file = $request->file('upload_document');
            $file_name = file_upload('/storage/user-documents', $file);
        }

        $order_type_id = OrderType::query()->where('key', 'open_a_real_account')->value('id');

        $existing_pending_order = Order::query()
            ->where([
                'application_id' => $user->application_id,
                'status' => Order::STATUS_PENDING,
                'order_type_id' => $order_type_id,
            ])
            ->whereJsonContains('extra_data->platform_name', $request->platform_name)
            ->exists();

        if ($existing_pending_order) {
            $request->session()->flash('info', trans('content.already_have_open_real_account_request'));

            return false;
        }

        $extra_data = [
            'mt_group_id' => $request->mt_group_id,
            'password' => $request->metatrader_password,
            'send_reports' => $request->send_reports,
            'platform_name' => $request->platform_name,
        ];

        if ($request->leverage) {
            $extra_data['leverage'] = $request->leverage;
        }

        if ($file_name) {
            $extra_data['upload_document'] = $file_name;
        }

        $order = Order::query()->create([
            'user_id' => $user->id,
            'application_id' => $user->application_id,
            'role_id' => $request->role_id,
            'ip_address' => ip_address(),
            'order_type_id' => $order_type_id,
            'status' => Order::STATUS_PENDING,
            'extra_data' => $extra_data,
            'executed_by' => $user?->id,
        ]);

        $request->session()->flash('status', trans('content.real_account_open_request'));

        MailHelper::sendOrderNotification($order);

        return true;
    }

    public function demoAccount()
    {
        $user = $this->user;

        $trading_platforms = TradingPlatform::getUserAvailablePlatforms(account_type: 'demo');

        $deposit_amounts = MtGroup::$balances;

        return view('templates.crm.members.open-demo-account', compact('user', 'trading_platforms', 'deposit_amounts'));
    }

    public function storeDemoAccount(Request $request)
    {
        $user = $this->user;

        $account_type = 'demo';
        $deposit_amounts = MtGroup::$balances;

        $group = $request->get('group');
        $deposit_amount = $request->get('balance');
        $metatrader_password = $request->get('metatrader_password');
        $send_reports = $request->get('send_reports');
        $leverage = $request->get('leverage');
        $platform = $request->get('trading_platform');

        $groupDetails_ids = MtGroup::query()
            ->where('account_type', $account_type)
            ->where('trading_platform_id', $platform)
            ->where('affiliate_website_id', $user->application->affiliate_website_id)
            ->pluck('id')
            ->toArray();

        $leverages_list = [];
        if ($group && $platform) {
            $mtGroupLvg = MtGroup::query()
                ->where('id', $group)
                ->where('account_type', $account_type)
                ->where('trading_platform_id', $platform)
                ->where('allow_leverage_on_reg', '1')
                ->first();

            if ($mtGroupLvg) {
                $leverages_list = $mtGroupLvg->leverages;
            }
        }

        $this->validate(request(), [
            'trading_platform' => 'required|numeric|exists:trading_platforms,id,deleted_at,NULL',
            'group' => 'required|in:' . implode(',', (array) $groupDetails_ids),
            'metatrader_password' => [
                'required',
                'string',
                'min:8', 'max:15',
                new StrongPassword(),
            ],
            'balance' => 'required|numeric|in:' . implode(',', (array) $deposit_amounts),
            'leverage' => [
                'nullable',
                'in:' . implode(',', (array) $leverages_list),
                Rule::requiredIf(function () use ($leverages_list) {
                    return count((array) $leverages_list) > 0;
                }),
            ],
            'send_reports' => 'nullable|boolean',
        ]);

        // get group id
        $groupDetails = MtGroup::query()
            ->where('id', $group)
            ->where('trading_platform_id', $platform)
            ->where('account_type', $account_type)
            ->with([
                'tradingPlatform',
                'affiliateWebsite' ,
                'tradingServer.configs'
            ])
            ->first();

        $leverage ??= $groupDetails->default_leverage;

        $inv_password = random_password();
        $phone_password = random_password();

        $platform_name = $groupDetails->tradingPlatform->name;
        switch (strtoupper($platform_name)) {
            case 'MT4':
                $meta_trader = new MetaTrader4();

                break;
            case 'MT5':
                $meta_trader = new MetaTrader5();

                break;
        }

        $demo_acc = $meta_trader->createDemoAccount([
            'application_id' => $user->application_id,
            'name' => $user->getEnglishUserName(),
            'phone' => $user->getUserPhone(),
            'address' => $user->getUserAddress() ?? '',
            'city' => $user->getUserCity() ?? '',
            'country' => $user->getUserCountry(),
            'email' => $user->email,
            'agent' => '',
            'group' => $groupDetails->name,
            'metatrader_password' => $metatrader_password,
            'phone_password' => $phone_password,
            'investor_password' => $inv_password,
            'leverage' => $leverage,
            'ip_address' => ip_address() ?? '',
            'remote_address' => $_SERVER['REMOTE_ADDR'] ?? '',
            'send_reports' => $send_reports ?? 0,
            'deposit_amount' => $deposit_amount,
            'state' => '',
            'zip' => '',
            'status' => '',
            'comment' => '',
            'language' => '',
            'company' => '',
            'lead_source' => $user->application->getLeadSource(),
        ], $groupDetails);

        $demo_acc = json_decode((string) $demo_acc, true);

        if ($demo_acc['status'] == 'success') {
            $login = $demo_acc['data']['Login'];

            // add a new account
            $new_account = MtAccount::insertNewMtAccount($account_type, [
                'login' => $login,
                'application_id' => $user->application_id,
                'mt_group_id' => $groupDetails->id,
                'send_reports' => $send_reports ?: 0,
            ]);

            try {
                // get role id
                $role_id = Role::assigneeBasedWorkflow('order', 'open_a_demo_account', $user->application->affiliate_website_id);

                // create new order
                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'role_id' => $role_id->id,
                    'ip_address' => ip_address(),
                    'order_type_id' => OrderType::query()->where('key', 'open_a_demo_account')->value('id'),
                    'status' => Order::STATUS_APPROVED,
                    'mt_account_id' => $new_account->id,
                    'executed_by' => auth()->user()?->id,
                    'extra_data' => [
                        'leverage' => $leverage,
                    ],
                ]);

                // get server name
                $server_name = null;
                $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($groupDetails, $groupDetails->affiliateWebsite->name ?? null);
                if (array_key_exists('SERVER_NAME', $trading_platform_config)) {
                    $server_name = $trading_platform_config['SERVER_NAME'];
                }

                // send email to client
                Mail::to($user->email)->locale(locale())->bcc('info@ingotbrokers.com')->send(new MembersStoreDemoAccount([
                    'user' => $user,
                    'login' => $login,
                    'password' => $metatrader_password,
                    'inv_password' => $inv_password,
                    'server_name' => $server_name,
                    'mt_group_name' => $groupDetails->display_name,
                    'platform_name' => $platform_name,
                ]));

                MailHelper::sendOrderNotification($order);
            } catch (Throwable $e) {
            }

            $request->session()->flash('success', trans('content.demo_account_created_successfully'));

            if (has_mobile_token()) {
                return back();
            }

            return redirect()->route('view-demo-accounts');
        } else {
            $error_msg = $demo_acc['message'] ?? null;
            $debug = $demo_acc['errors'] ?? [];

            ErrorLog::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'table_name' => 'mt_accounts',
                'error' => $error_msg,
                'debug' => json_encode($debug),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);

            // send an email to CS
            $cs_role = Role::roleAffiliateBased('jr-customer-service');
            if ($cs_role->department_email) {
                Mail::to($cs_role->department_email)
                    ->locale('en')
                    ->send(new NotifyOpenMtAccountIssue(
                        userObj: $user,
                        lang: 'en',
                        error_msg: $error_msg,
                        debug: $debug,
                        group_obj: $groupDetails
                    ));
            }

            $request->session()->flash('fail', trans('content.cant_create_an_account'));

            return back();
        }
    }

    public function viewRealAccounts(Request $request)
    {
        $user = $this->user;

        $password_types = [
            ['id' => '0', 'name' => 'Master Password'],
            ['id' => '1', 'name' => 'Investor Password'],
        ];

        $live_accounts = MtAccount::query()
            ->activeAccount()
            ->where('application_id', $user->application_id)
            ->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES);
            })
            ->when($request->get('platform'), function ($q) use ($request) {
                return $q->whereHas('mtGroup.tradingPlatform', function ($g) use ($request) {
                    $g->where('name', $request->get('platform'));
                });
            })
            ->when($request->get('group_id'), function ($q) use ($request) {
                return $q->where('mt_group_id', $request->get('group_id'));
            })
            ->with([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.currency',
                'mtGroup.tradingServer.configs',
                'metaTraderRealAccount'
            ])
            ->latest('id')
            ->get();

        rescue(function () use ($live_accounts) {
            $live_accounts->load([
                'metaTraderRealAccount'
            ]);
        }, report: true);

        if ($live_accounts->count() > MtAccount::MAX_NUM_ACCOUNTS) {
            foreach ($live_accounts as $mt_account) {
                $mt_account->setAttribute('balance', $mt_account->metaTraderRealAccount?->balance);
                $mt_account->setAttribute('leverage', $mt_account->metaTraderRealAccount?->leverage);
                $mt_account->setAttribute('equity', $mt_account->metaTraderRealAccount?->equity);
                $mt_account->setAttribute('free_margin', $mt_account->metaTraderRealAccount?->free_margin);
                $mt_account->setAttribute('credit', $mt_account->metaTraderRealAccount?->credit);
            }
        } else {
            foreach ($live_accounts as $mt_account) {
                try {
                    if ($mt_account->mtGroup->tradingPlatform->name == 'mt5') {
                        $mt5 = new MetaTrader5();
                        $user_info = $mt5->getClientInformation($mt_account->login, $mt_account->mtGroup);
                        $info = $mt5->getAccountInformation($mt_account->login, $mt_account->mtGroup);

                        $result = json_decode((string) $info, true);
                        $user_result = json_decode((string) $user_info, true);

                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_account->setAttribute('balance', $result['data']['Balance'] ?? 0);
                            $mt_account->setAttribute('leverage', $user_result['data']['Leverage'] ?? 0);
                            $mt_account->setAttribute('equity', $result['data']['Equity'] ?? 0);
                            $mt_account->setAttribute('free_margin', $result['data']['MarginFree'] ?? 0);
                            $mt_account->setAttribute('credit', $result['data']['Credit'] ?? 0);
                            $mt_account->setAttribute('margin', $result['data']['Margin'] ?? 0);
                        }
                    } else {
                        $mt4 = new MetaTrader4();
                        $info = $mt4->getAccountInformation($mt_account->login, $mt_account->mtGroup);

                        $result = json_decode($info, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_account->setAttribute('balance', $result['data']['balance']);
                            $mt_account->setAttribute('leverage', $result['data']['leverage']);
                            $mt_account->setAttribute('equity', $result['data']['equity']);
                            $mt_account->setAttribute('free_margin', $result['data']['freemargin'] ?? 0);
                            $mt_account->setAttribute('credit', $result['data']['credit'] ?? 0);
                            $mt_account->setAttribute('margin', $result['data']['margin'] ?? 0);
                        }
                    }
                } catch (Throwable $e) {
                }
            }
        }

        return view(
            'templates.crm.members.view-real-accounts',
            compact('user', 'live_accounts', 'password_types')
        );
    }

    public function viewDemoAccounts(Request $request)
    {
        $user = $this->user;

        $demo_accounts = MtAccount::query()
            ->activeAccount()
            ->where('application_id', $user->application_id)
            ->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', ['demo']);
            })
            ->when($request->get('platform'), function ($q) use ($request) {
                return $q->whereHas('mtGroup.tradingPlatform', function ($g) use ($request) {
                    $g->where('name', $request->get('platform'));
                });
            })
            ->when($request->get('group_id'), function ($q) use ($request) {
                return $q->where('mt_group_id', $request->get('group_id'));
            })
            ->with([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.currency',
                'mtGroup.tradingServer.configs'
            ])
            ->latest('id')
            ->get();

        rescue(function () use ($demo_accounts) {
            $demo_accounts->load([
                'metaTraderDemoAccount'
            ]);
        }, report: true);

        if ($demo_accounts->count() > MtAccount::MAX_NUM_ACCOUNTS) {
            foreach ($demo_accounts as $mt_account) {
                $mt_account->setAttribute('balance', $mt_account->metaTraderDemoAccount?->balance);
                $mt_account->setAttribute('leverage', $mt_account->metaTraderDemoAccount?->leverage);
                $mt_account->setAttribute('equity', $mt_account->metaTraderDemoAccount?->equity);
                $mt_account->setAttribute('free_margin', $mt_account->metaTraderDemoAccount?->free_margin);
                $mt_account->setAttribute('credit', $mt_account->metaTraderDemoAccount?->credit);
            }
        } else {
            foreach ($demo_accounts as $mt_account) {
                try {
                    if ($mt_account->mtGroup->tradingPlatform->name == 'mt5') {
                        $mt5 = new MetaTrader5();
                        $user_info = $mt5->getClientInformation($mt_account->login, $mt_account->mtGroup);
                        $info = $mt5->getAccountInformation($mt_account->login, $mt_account->mtGroup);
                        $result = json_decode((string) $info, true);
                        $user_result = json_decode((string) $user_info, true);

                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_account->setAttribute('balance', $result['data']['Balance'] ?? 0);
                            $mt_account->setAttribute('leverage', $user_result['data']['Leverage'] ?? 0);
                            $mt_account->setAttribute('equity', $result['data']['Equity'] ?? 0);
                            $mt_account->setAttribute('free_margin', $result['data']['MarginFree'] ?? 0);
                            $mt_account->setAttribute('credit', $result['data']['Credit'] ?? 0);
                        }
                    } else {
                        $mt4 = new MetaTrader4();
                        $info = $mt4->getAccountInformation($mt_account->login, $mt_account->mtGroup);

                        $result = json_decode($info, true);
                        if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                            $mt_account->setAttribute('balance', $result['data']['balance']);
                            $mt_account->setAttribute('leverage', $result['data']['leverage']);
                            $mt_account->setAttribute('equity', $result['data']['equity']);
                            $mt_account->setAttribute('free_margin', $result['data']['freemargin'] ?? 0);
                            $mt_account->setAttribute('credit', $result['data']['credit'] ?? 0);
                        }
                    }
                } catch (Throwable $e) {
                }
            }
        }

        return view(
            'templates.crm.members.view-demo-accounts',
            compact('user', 'demo_accounts')
        );
    }

    public function viewWalletSummary(Request $request)
    {
        $application_id = $this->user->application_id;

        $summary = $mt_account_curr = $payment_gateways = [];
        $total_withdrawals = $total_deposits = 0;

        $application = Application::query()->with([
            'mainAppWallet.currency:id,code',
            'mtAccount.mtGroup.currency:id,code',
            'mainUser',
        ])->withAggregate('appType', 'name')
            ->findOrFail($application_id);

        $user = $application->mainUser;

        $app_wallet = $application->mainAppWallet;

        $transactions_summary = new Collection();

        $transfer_summary = new Collection();

        $statuses = Transaction::$statuses;

        foreach ($application->mtAccount as $a) {
            $mt_account_curr[$a->login] = $a->mtGroup?->currency?->code;
        }

        $wallet_transactions = $application->transaction()->whereHas('transactionType', function ($type) {
            $type->whereNotIn('key', ['held', 'unheld']);
        });

        // show only paid transactions
        $commissions_summary = $application->commissionTransactions()
            ->where('paid', CommissionTransaction::COMMISSION_PAID)
            ->commissionTransactions($application_id);

        if ($request->has('transaction_from')) {
            $wallet_transactions->where('created_at', '>=', $request->get('transaction_from'));
            $commissions_summary->where('paid_at', '>=', $request->get('transaction_from'));
        }

        if ($request->has('transaction_to')) {
            $wallet_transactions->where('created_at', '<=', $request->get('transaction_to'));
            $commissions_summary->where('paid_at', '<=', $request->get('transaction_to'));
        }

        if ($request->has('transaction_type')) {
            $wallet_transactions->whereIn('transaction_type_id', $request->get('transaction_type'));
        }

        if ($request->has('payment_gateway_ids')) {
            $wallet_transactions->whereIn('source', $request->get('payment_gateway_ids'));
        }

        if ($request->has('ignore_rejected')) {
            $wallet_transactions->where('status', '!=', '-1');
        }

        $wallet_transactions = $wallet_transactions
            ->whereDoesntHave('hidden')
            ->with([
                'trashedSenderMtAccount.mtGroup',
                'trashedRecMtAccount.mtGroup',
                'paymentGateway:id,name,slug',
                'appPaymentBank',
                'appPaymentGateway',
                'appWallet',
                'originalTransaction.currency',
                'transactionType:id,name,key',
                'walletCurrencyAfterTransaction',
                'appPayment',
                'executedBy',
                'oldestTransactionLog.executedBy'
            ])
            ->withAggregate('RecCurrency', 'code')
            ->withAggregate('ReqCurrency', 'code')
            ->get();

        $commissions_summary = $commissions_summary->with(['mtAccount'])->get();

        // filter commission transaction only
        if ($request->has('transaction_type') && !in_array('commission', $request->get('transaction_type'))) {
            $commissions_summary = [];
        }

        $negative_tx_types = TransactionType::query()->where('direction', 'out')->where('key', '!=', 'commission')->pluck('id')->toArray();

        $positive_tx_types = TransactionType::query()->where('direction', 'in')->where('key', '!=', 'commission')->pluck('id')->toArray();

        try {
            $transactions_summary = $transfer_summary->concat($wallet_transactions)->concat($commissions_summary);

            $counter = 1;

            $transaction_type_ids = TransactionType::query()
                ->whereIn('key', [
                    'deposit',
                    'withdrawal',
                    'deposit_correction',
                    'withdrawal_correction',
                ])
                ->pluck('id', 'key')
                ->toArray();

            foreach ($transactions_summary as $transaction) {
                $account_number = $payment_gateway = $transaction_currency = $amount = $account_number_url = null;
                $wallet_transaction = $exchanger_transaction = false;

                $summary[$counter]['count'] = ++$counter;

                if ($transaction instanceof Transaction) {
                    $summary[$counter]['transaction_id'] = $transaction->id;
                    $summary[$counter]['executed_by'] = $transaction->executedBy->full_name ?? '-';
                    $summary[$counter]['created_by'] = $transaction->oldestTransactionLog->executedBy->full_name ?? '-';
                    $summary[$counter]['executed_at'] = $transaction->executed_at;
                    $summary[$counter]['transaction'] = $transaction->transactionType->name;

                    if (in_array($transaction->transactionType->name, Transaction::$internal_wallet_transactions)) {
                        $wallet_transaction = true;
                    }

                    if (in_array($transaction->transactionType->name, Transaction::$exchanger_transactions)) {
                        $exchanger_transaction = true;
                    }

                    if ($wallet_transaction) {
                        $payment_gateway = trans('content.wallet');
                    } else {
                        $payment_gateway = $transaction->paymentGateway?->name;
                    }

                    if ((in_array($transaction->transactionType->id, [$transaction_type_ids['deposit'], $transaction_type_ids['deposit_correction']])
                            && $transaction->sender_mt_account_id)
                        || (in_array($transaction->transaction_type_id, [$transaction_type_ids['withdrawal'], $transaction_type_ids['withdrawal_correction']])
                            && $transaction->rec_mt_account_id)
                    ) {
                        $payment_gateway = trans('content.metatrader');
                    }

                    $summary[$counter]['payment_gateway'] = $payment_gateway;

                    if ($transaction->sender_mt_account_id || $transaction->rec_mt_account_id) {
                        $account_number = implode(' > ', array_filter([
                            $transaction->trashedSenderMtAccount?->login,
                            $transaction->trashedRecMtAccount?->login,
                        ]));
                    } elseif ($wallet_transaction || $exchanger_transaction) { // wallet transaction
                        $account_number = $transaction->appWallet?->getAppWalletId();
                    } elseif ($transaction->source) {
                        if (in_array($transaction->paymentGateway?->slug, PaymentGateway::$required_bank_gateways)) {
                            $app_payment = $transaction->appPaymentBank()?->withTrashed()->first();
                        } else {
                            $app_payment = $transaction->appPaymentGateway()?->withTrashed()->first();
                        }

                        $account_number = $app_payment->account_number ?? null;
                        if ($account_number) {
                            $account_number = string_mask($account_number);
                        }
                    }

                    $summary[$counter]['account_number'] = $account_number ?? '-';
                    $summary[$counter]['account_number_url'] = $account_number_url;
                    $summary[$counter]['created_at'] = $transaction->executed_at ? $transaction->executed_at : $transaction->created_at;

                    // wallet deduction
                    if (in_array($transaction->transaction_type_id, $negative_tx_types)) {
                        $summary[$counter]['amount_out'] = number_format($transaction->req_amount * -1, 4, '.', '');
                        $client_amount = number_format($transaction->rec_amount, 4, '.', '') . ' ' . $transaction->rec_currency_code;

                        $transaction_currency = $transaction->req_currency_code;
                    } else {
                        if (in_array($transaction->status, ['1'])) {
                            $summary[$counter]['amount_in'] = number_format($transaction->rec_amount, 2, '.', '');
                            $transaction_currency = $transaction->rec_currency_code;
                        } else {
                            $summary[$counter]['amount_in'] = number_format($transaction->req_amount, 2, '.', '');
                            $transaction_currency = $transaction->req_currency_code;
                        }

                        $client_amount = number_format($transaction->req_amount, 4, '.', '') . ' ' . $transaction->req_currency_code;
                    }

                    $summary[$counter]['currency'] = $transaction_currency;
                    $summary[$counter]['exchange_rate'] = $transaction->exchange_rate;
                    $summary[$counter]['usd_amount'] = number_format($transaction->usd_amount, 4);
                    $summary[$counter]['executed_at'] = $transaction->executed_at ?? '-';
                    $summary[$counter]['created_at'] = $transaction->created_at ?? '-';

                    if (!empty($transaction->wallet_balance_after_transaction)) {
                        $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 4) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                    }

                    $summary[$counter]['date'] = $transaction->created_at?->format('Y-m-d H:i:s A') ?? '-';
                    $summary[$counter]['status'] = $statuses[$transaction->status];
                    $summary[$counter]['comment'] = $transaction->comment;
                    $summary[$counter]['id'] = $transaction->id;
                    $summary[$counter]['fee'] = $transaction->fee;
                    $summary[$counter]['client_amount'] = $client_amount;
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';

                    if ($transaction->transactionType->cancelable && $transaction->status == '0'
                        && auth()->user()?->can('cancel-transaction', $transaction)
                    ) {
                        $summary[$counter]['can_cancel'] = true;
                    } else {
                        $summary[$counter]['can_cancel'] = false;
                    }

                    $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 4) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                } elseif ($transaction instanceof CommissionTransaction) {
                    $summary[$counter]['transaction_id'] = $transaction->id;
                    $summary[$counter]['executed_by'] = 'INGOT Brokers';
                    $summary[$counter]['executed_at'] = $transaction->created_at ?? '-';
                    $summary[$counter]['transaction'] = trans('content.commission_transaction');
                    $summary[$counter]['payment_gateway'] = trans('content.metatrader');
                    $summary[$counter]['account_number'] = $transaction->mtAccount?->login;
                    $summary[$counter]['amount_in'] = $transaction->commission;
                    $summary[$counter]['currency'] = $transaction->offer_currency;
                    $summary[$counter]['client_amount'] = '-';
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';
                    $summary[$counter]['created_at'] = $transaction->paid_at;
                    $summary[$counter]['executed_at'] = $transaction->paid_at;
                    $summary[$counter]['status'] = 'approved';
                    $summary[$counter]['usd_amount'] = $transaction->usd_amount ?? '-';
                    if (!empty($transaction->wallet_balance_after_transaction)) {
                        $summary[$counter]['wallet_balance_after_transaction'] = number_format($transaction->wallet_balance_after_transaction, 4) . ' ' . $transaction->walletCurrencyAfterTransaction?->code;
                    }
                } else {
                    $login = $transaction->login;
                    $summary[$counter]['transaction_id'] = $transaction->deal ?? '-';
                    $summary[$counter]['account_id'] = $transaction->account_id ?? '-';
                    $summary[$counter]['transaction'] = $transaction->comment;
                    $summary[$counter]['payment_gateway'] = 'Metatrader';
                    $summary[$counter]['account_number'] = $login;

                    $currency = array_key_exists($login, $mt_account_curr) ? $mt_account_curr[$login] : '-';

                    $profit = $transaction->profit * -1;
                    // positive amount is deduction from the wallet
                    // negative amount is addition to the wallet
                    if ($profit > 0) {
                        $summary[$counter]['amount_in'] = $profit;
                    } else {
                        $summary[$counter]['amount_out'] = $profit;
                    }
                    $summary[$counter]['currency'] = $currency;
                    $summary[$counter]['client_amount'] = '-';
                    $summary[$counter]['extra_transaction_id'] = $transaction->extra_transaction_id ?? '-';

                    $executed_at = $created_at = date('Y-m-d H:i:s', strtotime($transaction->open_time)) ?? '-';
                    $summary[$counter]['created_at'] = $created_at;
                    $summary[$counter]['executed_at'] = $executed_at;
                    $summary[$counter]['status'] = 'approved';
                }
            }
        } catch (Throwable $e) {
        }

        // paginate the array result
        $summary = ArrayPaginationHelper::paginate($request, $summary, 'created_at', perPage: 250);

        $total_withdrawals = $application->transaction()
            ->whereHas('transactionType', function ($type) {
                $type->whereIn('name', ['withdrawal', 'withdrawal_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)->sum('req_amount');

        $total_deposits = $application->transaction()
            ->whereHas('transactionType', function ($type) {
                $type->whereIn('name', ['deposit', 'deposit_correction']);
            })
            ->where('status', Transaction::STATUS_APPROVED)->sum('rec_amount');

        $total_commissions = null;
        if (in_array($application->app_type_name, AppType::$partnerAppTypes)) {
            $total_commissions = $application->commissionTransactions
                ->where('paid', CommissionTransaction::COMMISSION_PAID)
                ->sum('commission');
        }

        if (!$app_wallet) {
            $mt_account = MtAccount::query()
                ->activeAccount()
                ->where('application_id', $user->application_id)
                ->whereHas('mtGroup', function ($g) {
                    $g->where('account_type', 'wallet');
                })
                ->with('mtGroup.currency')
                ->first();

            if ($mt_account) {
                $mt5 = new MetaTrader5();
                $mt_account_information = $mt5->getAccountInformation($mt_account->login, $mt_account->mtGroup);

                $result = json_decode((string) $mt_account_information, true);
                if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                    $app_wallet['balance'] = $result['data']['Equity'] ?? '0';
                    $app_wallet['currency'] = $mt_account->mtGroup?->currency?->code;
                    $app_wallet = (object) $app_wallet;
                }
            }
        } else {
            $app_wallet->currency = $app_wallet->currency->code;
        }

        $transaction_types = TransactionType::query()->whereIn('key', [
            'deposit',
            'withdrawal',
            'bonus',
            'mt_deposit_from_wallet',
            'mt_withdraw_to_wallet',
            'internal_transfer',
        ])->pluck('name', 'id')->toArray();

        if (auth()->user()->can('access-agent-account')) {
            // append commission
            $transaction_types += TransactionType::query()->whereIn('key', [
                'commission'
            ])->pluck('name', 'id')->toArray();
        }

        return view('templates.crm.members.client-wallet-summary', compact(
            'summary',
            'app_wallet',
            'application',
            'total_deposits',
            'total_commissions',
            'total_withdrawals',
            'request',
            'application_id',
            'user',
            'transaction_types',
            'payment_gateways',
        ));
    }

    public function webTrader($id)
    {
        $user = $this->user;

        $mt_account = MtAccount::query()->where([
            'id' => $id,
            'application_id' => $user->application_id,
        ])->with([
            'mtGroup.tradingPlatform:id,name',
            'mtGroup.tradingServer.configs'
        ])->firstOrFail();

        $server = $web_trading_url = null;

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        $login = $mt_account->login;
        $version = preg_replace('/[^0-9.]+/', '', $platform);

        $trading_platform_config = PlatformConfigurationsHelper::getConfigByMtGroup($mt_account->mtGroup);

        if ($trading_platform_config) {
            $server = $trading_platform_config['SERVER_NAME'] ?? null;

            if ($version == 5 && !empty($trading_platform_config['WEB_TRADING_URL'])) {
                $themeMode = $user->getUserThemeMode() === 'dark' ? 1 : 0;
                $hostName = host_name();
                $lang = locale();

                $web_trading_url = sprintf(
                    '%s/terminal?lang=%s&theme-mode=%d&mode=connect&utm_source=%s&utm_campaign=webtrader&first_name=%s&last_name=%s&email=%s',
                    $trading_platform_config['WEB_TRADING_URL'],
                    $lang,
                    $themeMode,
                    urlencode($hostName),
                    urlencode($user->first_name),
                    urlencode($user->last_name),
                    urlencode($user->email)
                );
            }
        }

        return view('templates.crm.members.web-trader', compact(
            'version',
            'server',
            'login',
            'web_trading_url',
        ));
    }

    public function accountLabel($mt_account_id)
    {
        $user = $this->user;

        $mt_account = MtAccount::query()
            ->where('id', $mt_account_id)
            ->where([
                'application_id' => $user->application_id,
                'hidden' => 0,
            ])
            ->firstOrFail();

        return view('templates.crm.members.account-label', compact('mt_account', 'user'));
    }

    public function storeAccountLabel(Request $request)
    {
        $user = $this->user;

        $user_mt_account_ids = $user->application->mtAccount()->activeAccount()->pluck('login')->toArray();

        $this->validate(request(), [
            'login' => ['required', 'in:' . implode(',', (array) $user_mt_account_ids)],
            'label' => 'required|string|max:50',
        ]);

        $login = $request->get('login');
        $label = $request->get('label');

        try {
            MtAccount::query()->where(['application_id' => $user->application_id, 'login' => $login])->update(['label' => $label]);

            $request->session()->flash('success', trans('content.updated_successfully'));
        } catch (Throwable $e) {
            $request->session()->flash('fail', trans('content.request_failed'));
        }

        return redirect()->route('view-accounts');
    }

    public function changeLeverage($mt_account_id)
    {
        $user = $this->user;

        $leverage = $current_leverage = $current_equity = null;

        $mt_account = MtAccount::query()
            ->activeAccount()->realAccounts()
            ->where('id', $mt_account_id)
            ->where('application_id', $user->application_id)
            ->with(['mtGroup'])
            ->firstOrFail();

        abort_if(in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES) || !$mt_account->mtGroup->allow_change_leverage, 403);

        $leverages = (array) $mt_account->mtGroup->leverages;
        $max_leverage_allowed = MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;
        $max_count_dynamic_leverage_accounts = MtAccount::MAX_COUNT_DYNAMIC_LEVERAGE_ACCOUNTS;

        try {
            $current_leverage = MtAccount::getMtAvailableLeverage($mt_account) ?? null;
        } catch (Throwable $e) {
        }

        // filter and get all accounts which has D. leverage
        $leverage_changed_accounts = $user->application->mtAccount()
            ->realAccounts()
            ->activeAccount()
            ->get()
            ->filter(function (MtAccount $account) {
                return $account->isLeverageChangedToMax();
            });

        // get count of accounts in the same group
        $group_accounts_count = $leverage_changed_accounts
            ->where('mt_group_id', $mt_account->mt_group_id)
            ->where('id', '!=', $mt_account->id)
            ->count();

        if ($group_accounts_count >= $max_count_dynamic_leverage_accounts) {
            $leverages = array_filter($leverages, function ($value) use ($max_leverage_allowed) {
                return $value <= $max_leverage_allowed;
            });

            // push current_leverage to $leverages if not exists
            if (!in_array($current_leverage, $leverages)) {
                $leverages[] = (string) $current_leverage;
            }
        }

        $leverage_terms = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => [
                'leverage-change-terms',
                'leverage-acknowledgement',
                'dynamic-leverage-terms-and-conditions'
            ]],
            'where_json_contains' => ['countries' => ['all', $user->country_id]],
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('file', 'key')->all();

        // to display the terms and conditions for dynamic leverage change
        $is_dynamic_leverage = $mt_account->mtGroup->allow_change_leverage == MtGroupAllowLeverageOptions::YES_INSTANT->value;

        return view('templates.crm.members.change-leverage', compact(
            'mt_account',
            'user',
            'leverages',
            'current_leverage',
            'leverage_terms',
            'is_dynamic_leverage'
        ));
    }

    public function storeChangeLeverage(Request $request, $account_id)
    {
        $user = $this->user;
        $leverage = $request->get('leverage');

        $mt_account = MtAccount::query()
            ->where('id', $account_id)
            ->where('application_id', $user->application_id)
            ->activeAccount()->realAccounts()
            ->with([
                'mtGroup.tradingPlatform:id,name'
            ])
            ->firstOrFail();

        abort_if(in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES) || !$mt_account->mtGroup->allow_change_leverage, 403);

        $max_leverage_allowed = MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;
        $max_count_dynamic_leverage_accounts = MtAccount::MAX_COUNT_DYNAMIC_LEVERAGE_ACCOUNTS;

        // filter and get all accounts which has D. leverage
        $leverage_changed_accounts = $user->application->mtAccount()
            ->realAccounts()
            ->activeAccount()
            ->get()
            ->filter(function (MtAccount $account) {
                return $account->isLeverageChangedToMax();
            });

        // get count of accounts in the same group
        $group_accounts_count = $leverage_changed_accounts
            ->where('mt_group_id', $mt_account->mt_group_id)
            ->where('id', '!=', $mt_account->id)
            ->count();

        // check if one of the accounts his leverage is already changed to max leverage
        if ($group_accounts_count >= $max_count_dynamic_leverage_accounts) {
            return back()->with('fail', __('content.limit_to_change_leverage', ['max' => $max_leverage_allowed]));
        }

        $request->validate([
            'login' => 'required|numeric',
            'leverage' => [
                'required',
                'numeric',
                Rule::in($mt_account->mtGroup->leverages ?? [])
            ],
            'terms' => 'required|accepted',
            'terms2' => [
                'nullable',
                Rule::requiredIf(function () use ($user) {
                    return $user->can('access-jsc-regulation');
                }),
            ],
        ]);

        $shouldChangeInstantly = $mt_account->mtGroup->allow_change_leverage == MtGroupAllowLeverageOptions::YES_INSTANT->value;

        $platformName = strtoupper($mt_account->mtGroup->tradingPlatform->name);

        $orderStatus = Order::STATUS_PENDING;

        $metaTrader = match ($platformName) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
            default => null,
        };

        try {
            if ($shouldChangeInstantly) {
                $response = $metaTrader->updateAccountLeverage([
                    'login' => $mt_account->login,
                    'leverage' => $leverage,
                ], $mt_account->mtGroup);

                $response = json_decode($response, true);

                if ($response['status'] !== 'success') {
                    throw new Exception($response['message']);
                }

                $orderStatus = Order::STATUS_APPROVED;
            }
        } catch (Throwable $exception) {
            report_error([
                'user_id' => $user?->id,
                'application_id' => $user?->application_id,
                'table_name' => 'Change Leverage Request Failed',
                'request' => json_encode($request->all()),
                'error' => $exception->getMessage(),
                'line' => __LINE__,
                'url' => request()->url() ?? null,
                'ip_address' => ip_address() ?? null,
            ]);

            return back()->with('fail', __('content.something_went_wrong'));
        }

        // create a new order
        $orderTypeId = OrderType::query()->where('key', 'update_account_leverage')->value('id');
        $assignRole = Role::assigneeBasedWorkflow('order', 'update_account_leverage', $user->application->affiliate_website_id);
        $userLocale = locale();

        $orderAttributes = [
            'application_id' => $user->application_id,
            'order_type_id' => $orderTypeId,
            'status' => (string) $orderStatus,
            'mt_account_id' => $mt_account->id,
        ];

        $orderData = [
            'user_id' => $user->id,
            'extra_data' => [
                'leverage' => $leverage,
            ],
            'role_id' => $orderStatus === Order::STATUS_APPROVED ? $user->role_id : $assignRole?->id,
            'ip_address' => ip_address(),
            'executed_by' => $user->id,
        ];

        if ($orderStatus === Order::STATUS_PENDING) {
            $order = Order::query()->updateOrCreate($orderAttributes, $orderData);
        } else {
            $order = Order::query()->create(array_merge($orderAttributes, $orderData));
        }

        try {
            if ($order->wasRecentlyCreated) {
                if ($shouldChangeInstantly) {
                    // notify the client
                    Mail::to($user->email)
                        ->locale($userLocale)
                        ->send(new ApproveUpdateAccountLeverage($order, $userLocale));
                } elseif ($assignRole?->department_email) {
                    // pending order, notify the assigned role
                    $notify_roles = Role::notificationListBasedWorkflow(
                        category: 'order',
                        type: 'update_account_leverage',
                        affiliate_website_id: $user->application->affiliate_website_id
                    );

                    if ($notify_roles) {
                        Mail::to($notify_roles)->send(new MembersChangeLeverage());
                    }
                }
            }
        } catch (Throwable $e) {
        }

        $request->session()->flash('info', trans('content.leverage_changed_successfully'));

        resolve(CacheHelper::class)->flushTags([
            "{$mt_account->application_id}:mt_accounts_leverages"
        ]);

        return redirect()->route('view-accounts');
    }

    public function getGroupSpecs(Request $request)
    {
        $group_num = $request->get('group_num');
        $account_type = $request->get('account_type');
        $specs_data = [];
        $exists = false;

        app()->setLocale($request->get('locale') ?? 'en');

        $mt_group = MtGroup::query()
            ->where('id', $group_num)
            ->where('account_type', $account_type)
            ->with('offerAccountType')
            ->first();

        if ($mt_group) {
            // check user registered mt groups
            $exists = $this->user->application->realMtAccount()->where('mt_group_id', $mt_group->id)->exists();
            $exists = $exists ? trans('content.request') : trans('content.open_an_account');

            if ($mt_group->offerAccountType && empty($mt_group->mt_account_id)) {
                $mt_group_specs = OfferAccountType::getTranslatedContent(OfferAccountType::query()->where('id', $mt_group->mt_group_spec_id)->get(), session('locale'));
                $specs_data = $mt_group_specs->first()->toArray();

                $specs_data['currency_codes'] = implode(', ', Currency::query()->whereIn('id', json_decode($specs_data['currencies']))->pluck('code')->toArray());
                $specs_data['trading_platforms'] = implode('/ ', TradingPlatform::query()->whereIn('id', json_decode($specs_data['trading_platform_ids']))->pluck('name')->toArray());

                $max_leverage = null;
                if (is_array($mt_group->leverages) && count($mt_group->leverages)) {
                    $max_leverage = max($mt_group->leverages ?? []) ;
                }
                $specs_data['max_leverage'] = $max_leverage ?? $specs_data['leverage'];
            }
        }

        // get the biggest leverage
        return response([
            'specs' => $specs_data,
            'exists' => $exists,
        ]);
    }

    public function getGroupConfigurations(Request $request)
    {
        $leverages = $balances = [];

        $group_num = $request->get('group_num');
        $account_type = $request->get('account_type');

        $mt_group = MtGroup::query()->where('id', $group_num)->where('account_type', $account_type)->first();

        if ($mt_group) {
            if ($mt_group->allow_leverage_on_reg) {
                foreach ($mt_group->leverages as $leverage) {
                    $leverages[] = $leverage;
                }
            }

            $balances = $mt_group->balances ?? [];
        }

        return response([
            'leverages' => $leverages,
            'balances' => $balances,
            'upload_document' => $mt_group->upload_document ?? '0',
            'is_dynamic_leverage' => $mt_group?->allow_change_leverage == MtGroupAllowLeverageOptions::YES_INSTANT->value ? '1' : '0',
        ]);
    }

    public function getTradingGroups(Request $request, $ignore_currency = false)
    {
        $account_type = $request->get('account_type');

        $available_groups = $this->getTradingGroupsBuilder($request, $ignore_currency);

        if ($account_type == 'demo' && count($available_groups) == 0) {
            $available_groups = $this->getTradingGroupsBuilder($request, true);
        }

        return response(['groups' => $available_groups]);
    }

    private function getTradingGroupsBuilder(Request $request, $ignore_currency = false)
    {
        $user = $this->user;

        $where_arr = $app_av_groups = $groups = [];
        $parent_relation = $parent_app_type = null;

        $account_type = $request->get('account_type');
        $currency_id = $request->get('currency_id');
        $trading_platform_id = $request->get('trading_platform');

        $affiliate_website_id = $user->application->affiliate_website_id;
        $app_relation = $user->application->appRelation;
        if ($app_relation) {
            // if has parent application, referral or partner
            $parent_relation = $app_relation->parentApplication;
            $parent_app_type = $app_relation->parentApplication->appType?->name ?? null;
        }

        $available_groups = MtGroup::query()->active();

        // display accounts for device mode
        if (has_mobile_token() == true) {
            $available_groups->whereIn('enabled_for', [1, 3]); // all and mobile
        } else {
            $available_groups->whereIn('enabled_for', [2, 3]); // all and crm
        }

        $where_arr = [
            'trading_platform_id' => $trading_platform_id,
        ];

        if (!empty($account_type)) {
            $where_arr['account_type'] = $account_type;
        }

        if ($user->role->name == 'whitelabel') {
            $available_groups->whereHas('mtAccount', function ($q) use ($user) {
                $q->where('application_id', $user->application_id);
            })->where($where_arr);
        } else {
            // if user want to open a real account
            if ($account_type != 'demo') {
                $app_av_groups = AppAvailableGroup::query()->where('application_id', $user->application_id)->pluck('mt_group_id')->toArray() ?? [];
                $app_av_offer = AppAvailableOffer::query()->where('application_id', $user->application_id)->first()?->mtGroups() ?? [];

                if (!is_array($app_av_offer)) {
                    $app_av_offer = $app_av_offer->toArray();
                }

                $groups = array_merge($app_av_offer, $app_av_groups);

                /**
                 * IF: has no app available groups and
                 * - has no referral or has referral but not agent
                 * - has referral and app available groups is empty
                 */

                // if the client has an app available groups OR app available offer
                if ($groups) {
                    $available_groups->where($where_arr)->whereIn('id', $groups);
                    // has parent and the parent has referral link config
                } elseif ($parent_relation && $parent_relation?->referralLinksConfig?->type) {
                    $shared_groups = MtGroupShared::query()
                        ->where(function ($sg) use ($parent_relation) {
                            $sg->where('application_id', $parent_relation->id);
                        })
                        ->whereHas('mtGroup', function ($group) use ($where_arr) {
                            $group->where($where_arr);
                        })
                        ->pluck('mt_group_id')
                        ->toArray();

                    # In case there is existing shared group
                    if ($shared_groups) {
                        $available_groups->whereIn('id', $shared_groups);
                    } else {
                        $available_groups->where($where_arr)->whereHas('mtAccount', function ($m) use ($parent_relation) {
                            $m->where('application_id', $parent_relation->id)->activeAccount();
                        });
                    }
                } else {
                    if (!$user->can('auth-wallet')) {
                        // DEFAULT IS USD FOR THE CLIENTS WHO DON'T HAVE A WALLET
                        $where_arr['currency_id'] = Currency::query()->where('code', 'USD')->value('id');
                    } else {
                        $app_wallet = $user->application->appWallet()->first();
                        if ($app_wallet) {
                            $where_arr['currency_id'] = $app_wallet->currency_id;
                        } else {
                            // fall back currency
                            $where_arr['currency_id'] = $currency_id;
                        }
                    }
                }
            }

            $parent_demo_groups = [];

            // check if the client under parent and their parent has dedicated demo groups
            if ($account_type == 'demo' && $app_relation?->parent_app_id) {
                $parent_demo_groups = MtGroup::query()->where('account_type', 'demo')
                    ->whereHas('mtAccount', function ($m) use ($app_relation) {
                        $m->where('application_id', $app_relation->parent_app_id);
                    })->pluck('id')->toArray();
            }

            if ($account_type == 'demo' && $parent_relation && count($parent_demo_groups) > 0) {
                $available_groups->where($where_arr)->whereHas('mtAccount', function ($m) use ($parent_relation) {
                    $m->where('application_id', $parent_relation->id);
                });
            } elseif ($account_type == 'demo' || ($account_type == 'real' && empty($groups) && !$parent_relation?->referralLinksConfig?->type)) {
                $available_groups->where(function ($q) use ($user, $affiliate_website_id, $parent_relation, $account_type, $ignore_currency) {
                    $q->whereHas('offerAccountType', function ($s) use ($user) {
                        $s->where(function ($u) use ($user) {
                            $u->whereJsonContains('authorized_regions', (string) $user->country_id)->orWhereJsonContains('authorized_regions', ['all']);
                        });
                    });

                    $q->where('affiliate_website_id', $affiliate_website_id);

                    if ($account_type == 'demo') {
                        $app_wallet = $user->application->mainAppWallet;

                        if (!$app_wallet || $ignore_currency) {
                            $currency_id = Currency::query()->where('code', 'USD')->value('id');
                        } else {
                            $currency_id = $app_wallet->currency_id;
                        }

                        $q->where('currency_id', $currency_id);
                    }

                    if ($parent_relation) {
                        $q->orWhereHas('mtGroupShareds', function ($a) use ($parent_relation) {
                            $a->where('application_id', $parent_relation->id);
                        });
                    }
                });

                $available_groups->where($where_arr);
            }
        }

        // display test groups only is user is testing user and not referred by a partner
        $isTestingUser = $user->isTest() && !in_array($parent_app_type, AppType::$partnerAppTypes) && $account_type != 'demo';

        $available_groups->testingClassification($isTestingUser);

        return  $available_groups->get()->toArray() ?? [];
    }

    public function swapFreeRequest($account_id)
    {
        $account = MtAccount::query()->where('id', $account_id)->where('application_id', auth()->user()->application_id)->firstOrFail();

        $swap_terms = AccountForm::query()->where('key', 'request-swap-free-terms')->value('file');

        return view('templates.crm.members.swap-free-request', compact('account', 'swap_terms'));
    }

    public function storeSwapFreeRequest(Request $request)
    {
        $this->validate($request, [
            'mt_account_id' => 'required|exists:mt_accounts,id',
            'login' => 'required|exists:mt_accounts,login',
            'swap_confirmation' => 'required|boolean',
        ]);

        $order_type = OrderType::query()->where('key', 'swap_free')?->first();

        if (!$order_type) {
            $request->session()->flash('info', trans('content.cant_process_your_request'));

            return back();
        }

        $order_role = Role::assigneeBasedWorkflow('order', 'swap_free', $this->user->application->affiliate_website_id);

        $order = Order::query()->updateOrCreate([
            'order_type_id' => $order_type->id,
            'application_id' => $this->user->application_id,
            'mt_account_id' => $request->mt_account_id,
            'status' => (string) Order::STATUS_PENDING,
        ], [
            'user_id' => $this->user->id,
            'executed_by' => $this->user->id,
            'role_id' => $order_role?->id,
            'ip_address' => ip_address(),
        ]);

        if (!$order->wasRecentlyCreated) {
            $request->session()->flash('info', trans('content.you_have_request_before'));
        } elseif ($order->wasRecentlyCreated) {
            try {
                MailHelper::sendOrderNotification($order);

                $request->session()->flash('info', trans('content.request_was_sent_for_review'));
            } catch (Throwable $e) {
                $request->session()->flash('fail', trans('content.something_went_wrong'));
            }
        }

        return redirect()->route('view-accounts');
    }
}
