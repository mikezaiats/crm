<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionEnum;
use App\Exports\InternalTransferHistoryExport;
use App\Exports\TransactionExport;
use App\Helpers\ArrayPaginationHelper;
use App\Helpers\ExchangeRateHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ExportDataToExcelJob;
use App\Models\Application;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\FlagType;
use App\Models\HiddenTransaction;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MtGroupAllocation;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\PageView;
use App\Models\PaymentGateway;
use App\Models\Role;
use App\Models\SiteBankingDetail;
use App\Models\TradingPlatform;
use App\Models\Transaction;
use App\Models\TransactionAttachement;
use App\Models\TransactionType;
use App\Models\User;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\SiteBankingDetailRepositoryInterface;
use App\Repositories\Interfaces\TransactionTypeRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $allocation_names = [];

        $statuses = Transaction::$statuses;

        $transactions = Transaction::query();

        $transactions->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('referral')) {
            $referral_selected = $request->get('referral');
            $transactions->whereHas('application', function ($app) use ($referral_selected) {
                $app->referral($referral_selected);
            });
        }

        if ($request->has('transaction_id')) {
            $transactions->extraTransactionId($request->get('transaction_id'));
        }

        if ($request->has('account_manager')) {
            $transactions->whereIn('account_manager_id', $request->get('account_manager'));
        }

        if ($request->has('reference_id')) {
            $transactions->referenceId($request->get('reference_id'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $transactions->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $transactions->toDate($request->get('to_date'));
        }

        $executed_from_selected = $request->get('executed_from_date');
        if (!empty($executed_from_selected)) {
            $transactions->executedFromDate($executed_from_selected);
        }

        $executed_to_date_selected = $request->get('executed_to_date');
        if (!empty($executed_to_date_selected)) {
            $transactions->executedToDate($executed_to_date_selected);
        }

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $transactions->where(function ($x) use ($name_selected) {
                $x->whereHas('user', function ($q) use ($name_selected) {
                    $q->name($name_selected);
                })->orWhereHas('application.company', function ($a) use ($name_selected) {
                    $a->name($name_selected);
                });
            });
        }

        if ($request->has('email')) {
            $email_selected = $request->get('email');
            $transactions->whereHas('user', function ($q) use ($email_selected) {
                $q->email($email_selected);
            });
        }

        if ($request->has('executed_by')) {
            $executed_by_selected = $request->get('executed_by');
            $transactions->whereHas('executedBy', function ($u) use ($executed_by_selected) {
                $u->name($executed_by_selected);
            });
        }

        if ($request->has('entity')) {
            $transactions->entity($request->get('entity'));
        }

        if ($request->has('gt_amount')) {
            $transactions->graterThanRecAmount($request->get('gt_amount'));
        }

        if ($request->has('lt_amount')) {
            $transactions->lessThanRecAmount($request->get('lt_amount'));
        }

        if ($request->has('req_currency')) {
            $transactions->reqCurrencyCode($request->get('req_currency'));
        }

        if ($request->has('rec_currency')) {
            $transactions->recCurrencyCode($request->get('rec_currency'));
        }

        if ($request->has('mt_account')) {
            $mt_account_selected = $request->get('mt_account');
            $transactions->where(function ($l) use ($mt_account_selected) {
                $l->whereHas('senderMtAccount', function ($q) use ($mt_account_selected) {
                    $q->where('login', $mt_account_selected);
                })->orWhereHas('recMtAccount', function ($q) use ($mt_account_selected) {
                    $q->where('login', $mt_account_selected);
                });
            });
        }

        if ($request->has('group')) {
            $group_selected = $request->get('group');
            $transactions->whereHas('application.mtAccount.mtGroup', function ($g) use ($group_selected) {
                $g->whereIn('id', $group_selected);
            });
        }

        if ($request->has('country')) {
            $country_selected = $request->get('country');
            $transactions->whereHas('user.country', function ($c) use ($country_selected) {
                $c->whereIn('id', $country_selected);
            });
        }

        if ($user->can('view-mt_group_allocation')) {
            $allocation_names = MtGroupAllocation::pluck('name', 'id')->toArray();
            if ($request->has('allocation')) {
                $allocation_selected = $request->get('allocation');
                $transactions->whereHas('application.mtAccount.mtGroup.mtGroupAllocation', function ($a) use ($allocation_selected) {
                    $a->where('id', $allocation_selected);
                });
            }
        }

        if ($request->has('type')) {
            $transactions->transactionType($request->get('type'));
        }

        if ($request->has('payment_gateway')) {
            $transactions->source($request->get('payment_gateway'));
        }

        if ($request->has('status')) {
            $transactions->status($request->get('status'));
        }

        if ($request->has('department')) {
            $transactions->department($request->get('department'));
        }

        if ($request->has('bank')) {
            $transactions->bank($request->get('bank'));
        }

        if ($request->has('exchange')) {
            $transactions->exchange($request->get('exchange'));
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $transactions->whereHas('application', function ($a) use ($application_id) {
                $a->identifierId($application_id);
            });
        }

        if ($request->has('color')) {
            $transactions->whereHas('application.lastFlagType', function ($a) use ($request) {
                $a->color($request->get('color'));
            });
        }

        if ($request->has('flag_text')) {
            $transactions->whereHas('application.lastFlagType', function ($f) use ($request) {
                $f->content($request->get('flag_text'));
            });
        }

        $transactions->with([
            'transactionLogs.role',
            'user.application.appType',
            'user.country:id,name',
            'executedBy:id,first_name,last_name',
            'proceedBy:id,first_name,last_name',
            'accountManager.mainUser',
            'application.affiliateWebsite.regulationEntity',
            'application.lastFlagType.commenter',
            'lastFlagType.commenter',
            'role:id,display_name',
            'paymentGateway:id,name',
            'transactionType:id,name',
            'recCurrency:id,code',
            'reqCurrency:id,code',
            'hidden',
        ]);

        if ($export) {
            $transactions->with([
                'application.appRelation.closerApplication.mainUser',
                'application.appRelation.followerApplication.mainUser',
                'siteBank:id,beneficiary_bank',
                'senderMtAccount:id,login',
                'recMtAccount:id,login',
                'appPayment:id,account_number',
            ]);

            return $transactions;
        }

        $site_bank_details = resolve(SiteBankingDetailRepositoryInterface::class)->getAllWithCurrencyCode();

        $types = SiteBankingDetail::$type;

        $banks = $site_bank_details->where('type', $types['bank']);

        $exchanges = $site_bank_details->where('type', $types['exchange']);

        $transaction_types = resolve(TransactionTypeRepositoryInterface::class)->getAllPluckNameAndId();

        $payment_gateways = resolve(PaymentGatewayRepositoryInterface::class)->getAllPluckNameAndId();

        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $all_apps = Application::getBasedRoleApplicationsObj()->with('user');

        $departments = resolve(RoleRepositoryInterface::class)->getAllIsDepartment();

        $entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $account_manager = Application::getApplicationsManagers(clone $all_apps, Role::$account_manager_roles, active_only: false);

        $sort_selected = $request->get('sort');
        if ($sort_selected && $sort_selected == 'username') {
            $transactions->join('users', 'transactions.user_id', '=', 'users.id')
                ->orderByRaw("CASE WHEN(users.first_name = '') THEN users.last_name ELSE concat(users.first_name, ' ', users.last_name) END");
        } elseif (in_array($sort_selected, ['created_at', 'updated_at'])) {
            $transactions->latest($sort_selected ?? null);
        } else {
            $transactions->latest('id');
        }

        $flag_type_colors = FlagType::COLORS;

        $transaction_KPIs = [];

        $transactions = $transactions->paginate();

        $paymentRoles = resolve(RoleRepositoryInterface::class)->getAllPaymentRoles();

        foreach ($transactions as $transaction) {
            $transaction_KPIs[$transaction->id] = $transaction->kpiPayment($paymentRoles);
        }

        return view('templates.crm.admin.transaction.index', compact(
            'transactions',
            'account_manager',
            'transaction_types',
            'request',
            'statuses',
            'payment_gateways',
            'mt_groups',
            'allocation_names',
            'departments',
            'countries',
            'entities',
            'banks',
            'exchanges',
            'flag_type_colors',
            'transaction_KPIs'
        ));
    }

    public function export(Request $request)
    {
        try {
            ExportDataToExcelJob::dispatch(
                TransactionExport::class,
                get_class($this),
                'index',
                $request->all(),
                fileName: 'Transactions History',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;

        $transaction = Transaction::with([
            'paymentGateway',
            'transactionAttachements',
            'comments',
            'transactionLogs.reqCurrency',
            'transactionLogs.recCurrency',
            'transactionLogs.paymentGateway',
            'transactionLogs.role',
            'application.appWallet',
            'application.affiliateWebsite.regulationEntity',
            'user',
            'viewers.user.role',
        ])->findOrFail($id);

        PageView::createView($transaction);

        $auth_user = $this->user;

        if (!$transaction->checkRoleAccess($auth_user) || !$auth_user->can('edit-transaction')) {
            $readonly = 'disabled';
        }

        return $this->edit($transaction, $readonly);
    }

    public function edit($transaction, $readonly = null)
    {
        $auth_user = $this->user;

        $roles = [];

        $is_approved_trans = false;

        abort_if(!Application::isMyApplication($transaction->application_id), 403);

        $selected_user_id = request('user_id');

        $transaction_types = TransactionType::getTransactionTypes();

        $statuses = Transaction::$statuses;

        $mt_accounts = MtAccount::query()
            ->activeAccount()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })
            ->where(function ($m) use ($transaction) {
                $m->where('application_id', $transaction->application_id);

                $agent_app_id = $transaction->application->isBelongsToAgentApp();
                if ($agent_app_id) {
                    $m->orWhere('application_id', $agent_app_id);
                }
                if ($transaction->sender_mt_account_id) {
                    $m->orWhere('id', $transaction->sender_mt_account_id);
                }
                if ($transaction->rec_mt_account_id) {
                    $m->orWhere('id', $transaction->rec_mt_account_id);
                }
            })
            ->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::TRANSACTIONAL_ACCOUNT_TYPES);
            })
            ->pluck('login', 'id')
            ->toArray();

        $currencies = Currency::getTranslatedContent(Currency::getData(new Currency(), [
            'with_relations' => ['translations'],
        ]), session('locale'))->pluck('code', 'id')->toArray();

        $sources = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $approval_workflow = TransactionEnum::getWorkflow();

        $entity = $transaction->user->application->affiliate_website_id;

        if ($entity && array_key_exists($entity, $approval_workflow) && array_key_exists($transaction->transactionType->name, $approval_workflow[$entity])) {
            $work_flow = $approval_workflow[$entity][$transaction->transactionType->name];
            $allowed_departments = array_key_exists('departments', $work_flow) ? $work_flow['departments'] : [];

            if (count($allowed_departments) > 0) {
                $roles = Role::query()->whereIn('name', $allowed_departments)
                    ->pluck('display_name', 'id')
                    ->toArray();

                if (!in_array($auth_user->role->name, array_merge($work_flow['approval_role'], ['admin']))) {
                    unset($statuses['1']);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['rejectal_role'], ['admin']))) {
                    unset($statuses['-1']);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['suspend_role'], ['admin']))) {
                    unset($statuses['-3']);
                }
            }
        } else {
            abort(401);
        }

        if (!$roles) {
            $roles = Role::getAuthDeptRoles($auth_user);
        }

        if ($transaction->status == Transaction::STATUS_APPROVED) {
            $is_approved_trans = true;
        }

        $transaction_logs = $transaction->transactionLogs()
        ->with([
            'paymentGateway:id,name',
            'reqCurrency:id,code',
            'recCurrency',
            'executedBy:id,first_name,last_name',
            'role:id,display_name',
            'trashedSenderMtAccount:id,login',
            'trashedRecMtAccount:id,login',
        ])
        ->orderBy('id', 'Desc')
        ->get();

        $comments = $transaction->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $wallet_details = null;
        $app_wallet = $transaction->application->appWallet()->with(['currency'])->first();
        if (isset($app_wallet)) {
            $wallet_details = [
                'balance' => $app_wallet->balance,
                'currency' => $app_wallet->currency->code,
                'id' => $app_wallet->id,
            ];
        }

        $viewers = $transaction->viewers->sortByDesc('id');

        $flag_types = null;
        if (in_array($transaction->status, ['1', '-1'])) {
            $flag_types = $transaction->flagType()->with(['commenter', 'flagTypeLogs']);
        }

        $user_app_payment_banks = $transaction->application->appPaymentBank->pluck('account_number', 'id')->toArray() ?? [];
        $user_app_payment_gateways = $transaction->application->appPaymentGateway()
            ->select([
                'id',
                DB::raw('
                    CASE
                        WHEN JSON_UNQUOTE(extra_data->>"$.coin") IS NULL OR JSON_UNQUOTE(extra_data->>"$.coin") = ""
                        THEN account_number
                        ELSE CONCAT(UPPER(JSON_UNQUOTE(extra_data->>"$.coin")), " - ", account_number)
                    END as account_number
                ')
            ])
            ->pluck('account_number', 'id')
            ->toArray() ?? [];

        $user_app_payments = array_filter($user_app_payment_gateways + $user_app_payment_banks);

        $disable_update_comment = true;

        if ($transaction->status == '-3') {
            $disable_update_comment = 'disabled';
        }

        $slug = $transaction->paymentGateway?->slug ?? '';

        $site_banking_accounts = SiteBankingDetail::query()
            ->when($transaction->application->affiliate_website_id, function ($query, $websiteId) {
                $query->whereJsonContains('websites', (string) $websiteId);
            })
            ->when($slug, function ($query, $slug) {
                $types = SiteBankingDetail::$type;

                $query->when(
                    in_array($slug, PaymentGateway::$bank_gateways),
                    fn ($q) => $q->whereIn('type', [$types['bank'], $types['business_bank']])
                )->when(
                    in_array($slug, PaymentGateway::$exchange_gateways),
                    fn ($q) => $q->where('type', $types['exchange'])
                )->when(
                    in_array($slug, PaymentGateway::$online_bank),
                    fn ($q) => $q->where('type', $types['payid'])
                )->when(
                    $slug === 'cliq',
                    fn ($q) => $q->where('type', $types['cliq'])
                );
            })
            ->withAggregate('currency', 'code')
            ->get();

        return view('templates.crm.admin.transaction.edit', compact(
            'transaction',
            'transaction_types',
            'statuses',
            'disable_update_comment',
            'currencies',
            'sources',
            'roles',
            'mt_accounts',
            'readonly',
            'transaction_logs',
            'comments',
            'wallet_details',
            'is_approved_trans',
            'flag_types',
            'user_app_payments',
            'site_banking_accounts',
            'viewers'
        ));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $auth_user = $this->user;

        $check_order_auth = $transaction->checkRoleAccess($auth_user);
        $check_app_auth = Application::isMyApplication($transaction->application_id);
        if (!$check_app_auth || !$check_order_auth) {
            abort(403);
        }

        $this->validate(request(), [
            'sender_mt_account_id' => 'nullable|exists:mt_accounts,id,deleted_at,NULL',
            'rec_mt_account_id' => 'nullable|exists:mt_accounts,id|different:sender_mt_account_id',
            'transaction_type' => 'required',
            'status' => 'required',
            'app_payment_id' => 'nullable',
            'source' => 'nullable|exists:payment_gateways,id,deleted_at,NULL',
            'comment' => 'nullable|max:500',
            'req_amount' => 'required|numeric',
            'req_currency' => 'required|exists:currencies,id,deleted_at,NULL',
            'rec_amount' => 'nullable|numeric|required_with:rec_currency',
            'rec_currency' => 'nullable|required_with:rec_amount|exists:currencies,id,deleted_at,NULL',
            'exchange_rate' => 'nullable|numeric',
            'attachment.*' => 'nullable|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'extra_transaction_id' => 'nullable|string|max:191',
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'created_at' => 'required|date_format:Y-m-d H:i:s',
        ]);

        $payment_roles = Role::query()->whereIn('name', ['sr-payment-analyst', 'jr-payment-analyst'])->pluck('id', 'name')->toArray();
        if ($request->get('role_id') == $payment_roles['sr-payment-analyst'] && $transaction->role_id == $payment_roles['jr-payment-analyst']) {
            $transaction->proceed_by = $auth_user->id;
        }

        $transaction_type = TransactionType::query()->where('name', $request->transaction_type)->first();

        $transaction->transaction_type_id = $transaction_type->id;
        $transaction->status = $request->get('status');
        $transaction->app_payment_id = $request->get('app_payment_id');
        $transaction->source = $request->get('source');
        $transaction->ip_address = $request->ip();
        $transaction->comment = $request->get('comment') ?? $transaction->comment;
        $transaction->req_amount = $request->get('req_amount');
        $transaction->req_currency = $request->get('req_currency');
        $transaction->rec_amount = $request->get('rec_amount');
        $transaction->rec_currency = $request->get('rec_currency');
        $transaction->exchange_rate = $request->get('exchange_rate');
        $transaction->extra_transaction_id = $request->get('extra_transaction_id');
        $transaction->sender_mt_account_id = $request->get('sender_mt_account_id');
        $transaction->rec_mt_account_id = $request->get('rec_mt_account_id');
        $transaction->role_id = $request->get('role_id');
        $transaction->created_at = $request->get('created_at');
        $transaction->application_id = User::find($transaction['user_id'])->application_id;
        $transaction->executed_by = $auth_user->id;
        $transaction->save();

        $receipt_files = $request->file('attachment');
        if ($receipt_files) {
            if ($transaction->status != '-3') {
                TransactionAttachement::query()->where(['transaction_id' => $transaction->id])->delete();
            }
            foreach ($receipt_files as $receipt_file) {
                $directory = $transaction->status == '-3' ? 'attachments' : 'receipts';
                $file_name = file_upload("/storage/$directory/", $receipt_file);
                TransactionAttachement::query()->create(['transaction_id' => $transaction->id, 'attachement' => $file_name]);
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('transactions.index');
    }

    public function create(Request $request)
    {
        abort(403);
    }

    public function store(Request $request)
    {
        abort(403);
    }

    public function destroy(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        abort_if(!Application::isMyApplication($transaction->application_id), 403);

        $transaction->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function updateTransactionId(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $this->validate(request(), [
            'extra_transaction_id' => 'nullable|string|max:191',
        ]);

        $transaction->extra_transaction_id = $request->extra_transaction_id;
        $transaction->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('transactions.index');
    }

    public function toggleVisibility(Request $request, $id)
    {
        $hidden = HiddenTransaction::query()->where('transaction_id', $id)->get()?->first();

        if ($hidden) {
            $hidden->delete();
        } else {
            $hidden = new HiddenTransaction();
            $hidden->transaction_id = $id;
            $hidden->save();
        }

        $request->session()->flash('success', trans('content.updated_successfully'));
    }

    public function createMissing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'transaction_type' => 'required|string|exists:transaction_types,key,deleted_at,NULL',
            'amount' => 'required|numeric|gt:0',
            'currency' => 'required|string|max:10|exists:currencies,code,deleted_at,NULL',
            'application_id' => 'required|exists:applications,id,deleted_at,NULL',
            'ticket_number' => 'nullable|numeric',
            'created_at' => 'required|date_format:Y-m-d H:i:s',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data found when processing input.',
                'errors' => $validator->errors(),
            ], 400);
        }

        $application = Application::query()->with([
            'mainUser',
            'mainAppWallet.currency:id,code',
            'appMtWallet.mtGroup.currency:id,code',
        ])->find($request->application_id);

        if (!$application) {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'Application not found.',
            ], 404);
        }

        $transaction_type_id = TransactionType::query()->where('key', $request->transaction_type)->value('id');
        $req_currency_id = Currency::query()->where('code', $request->currency)->value('id');

        $walletCurrency = $application->mainAppWallet->currency ?? $application->appMtWallet->mtGroup->currency ?? null;

        if (!$walletCurrency) {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'User does not have a wallet to receive funds!',
            ], 400);
        }

        $exchange_details = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $request->amount,
            'from_currency' => $request->currency,
            'to_currency' => $walletCurrency->code,
        ]);

        if ($exchange_details['status'] !== 'success') {
            return response()->json([
                'isSuccess' => false,
                'errors' => 'Exchange rate not found!',
            ], 400);
        }

        Transaction::query()->updateOrCreate([
            'application_id' => $application->id,
            'user_id' => $application->mainUser->id,
            'comment' => $request->ticket_number ? ('Added missing transaction ticket: ' . $request->ticket_number) : null,
        ], [
            'account_manager_id' => $application->getAccountManager()->id,
            'transaction_type_id' => $transaction_type_id,
            'req_amount' => $request->amount,
            'req_currency' => $req_currency_id,
            'rec_amount' => $exchange_details['data']['net_amount'],
            'rec_currency' => $walletCurrency->id,
            'exchange_rate' => $exchange_details['data']['exchange_rate'],
            'role_id' => auth()->user()->role_id,
            'executed_by' => auth()->user()->id,
            'proceed_by' => auth()->user()->id,
            'ip_address' => ip_address(),
            'status' => Transaction::STATUS_APPROVED,
            'fee' => 0,
            'created_at' => $request->created_at ?? null,
            'updated_at' => $request->created_at ?? null,
            'executed_at' => $request->created_at ?? null,
            'app_wallet_id' => $application->mainAppWallet->id ?? null,
        ]);

        return response()->json([
            'isSuccess' => true,
            'message' => 'Transaction created successfully!',
        ], 201);
    }

    public function internalTransferHistory(Request $request, $export = 0)
    {
        $user = $this->user;
        $application_id = $user->application_id;

        $pAccounts = $transactions = $internalTransfers = [];
        $from_date = $to_date = null;

        $mtAccounts = MtAccount::query()->whereHas('application', function ($a) {
            $a->userApplications();
        });

        $name_selected = $request->get('name');
        if (!empty($name_selected)) {
            $mtAccounts->whereHas('application', function ($q) use ($name_selected) {
                $q->whereHas('user', function ($u) use ($name_selected) {
                    $u->name($name_selected);
                })->orWhereHas('company', function ($c) use ($name_selected) {
                    $c->name($name_selected);
                });
            });
        }

        $email_selected = $request->get('email');
        if (!empty($email_selected)) {
            $mtAccounts->whereHas('application', function ($q) use ($email_selected) {
                $q->whereHas('user', function ($u) use ($email_selected) {
                    $u->where('email', 'like', '%' . $email_selected . '%');
                });
            });
        }

        $logins_selected = $request->get('mt_accounts');
        if (!empty($logins_selected)) {
            $mt_accounts_selected = array_map('trim', explode(',', $logins_selected));
            $mtAccounts->whereIn('login', $mt_accounts_selected);
        }

        $group_selected = $request->get('group');
        if (!empty($group_selected)) {
            $mtAccounts->whereHas('mtGroup', function ($q) use ($group_selected) {
                $q->where('name', 'like', '%' . $group_selected . '%');
            });
        }

        $platform_selected = $request->get('trading_platform');
        if ($platform_selected) {
            $mtAccounts->whereHas('mtGroup', function ($g) use ($platform_selected) {
                $g->whereHas('tradingPlatform', function ($p) use ($platform_selected) {
                    $p->where('id', $platform_selected);
                });
            });
        }

        $mtAccounts->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', MtGroup::LIVE_ACCOUNT_TYPES);
        });

        $from_date_selected = $request->get('from_date');
        $startDate = ($from_date_selected ? $from_date_selected : date('Y-m-d')) . ' 00:00:00';

        $to_date_selected = $request->get('to_date');
        $endDate = ($to_date_selected ? $to_date_selected : date('Y-m-d')) . ' 23:59:59';

        $mtAccounts = $mtAccounts
            ->with([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.currency:id,code',
                'application.mainUser'
            ])
            ->get();

        $pAccounts = [];
        foreach ($mtAccounts as $account) {
            $userObj = $account->application->mainUser;
            $tradingPlatformName = $account->mtGroup->tradingPlatform->name;
            $login = $account->login;
            $currencyCode = $account->mtGroup->currency->code;
            $fullName = trim(($userObj->first_name ?? '') . ' ' . ($userObj->last_name ?? ''));

            $pAccounts[$tradingPlatformName][$login] = [
                'currency' => $currencyCode,
                'name' => $fullName,
            ];
        }

        $counter = 0;
        $transactions = [];
        foreach ($pAccounts as $platform => $logins) {
            $filter = [];
            $mt_logins = array_keys($logins);

            switch (strtoupper($platform)) {
                case 'MT4':
                    $filter = [
                        'select_arr' => [
                            'login',
                            'ticket',
                            'profit',
                            'open_time',
                            'comment',
                        ],
                        'where_in_arr' => [
                            'login' => $mt_logins,
                        ],
                        'where_arr' => [
                            ['action', '6'],
                            ['open_time', '>=', $startDate],
                            ['open_time', '<=', $endDate],
                        ],
                        'where_not_like_arr' => [
                            'comment' => ['mam', 'lpclose', 'lpopen', 'fee'],
                        ],
                        'where_like_arr' => [
                            'comment' => ['from', 'to'],
                        ],
                    ];

                    if ($to_date) {
                        $filter['where_arr'][] = [
                            'open_time', '<=', $to_date,
                        ];
                    }

                    try {
                        $transactions[$platform] = MT4Trade::getTransactions($filter)->get()->toArray();
                    } catch (Exception $e) {
                    }

                    break;

                case 'MT5':
                    $filter = [
                        'select_arr' => [
                            'login',
                            'deal as ticket',
                            'profit',
                            'time as open_time',
                            'comment',
                        ],
                        'where_in_arr' => [
                            'login' => $mt_logins,
                        ],
                        'where_arr' => [
                            ['action', '2'],
                            ['time', '>=', $startDate],
                            ['time', '<=', $endDate],
                        ],
                        'where_not_like_arr' => [
                            'comment' => ['mam', 'lpclose', 'lpopen', 'fee'],
                        ],
                        'where_like_arr' => [
                            'comment' => ['from', 'to'],
                        ],
                    ];

                    try {
                        $transactions[$platform] = MT5Deal::getTransactions($filter)->get()->toArray();
                    } catch (Exception $e) {
                    }

                    break;
            }

            if ($transactions) {
                foreach ($transactions[$platform] as $trans) {
                    $login = $trans['login'];
                    $currency = $pAccounts[$platform][$login]['currency'];

                    $internalTransfers[$counter]['login'] = $login;
                    $internalTransfers[$counter]['platform'] = $platform;
                    $internalTransfers[$counter]['currency'] = $currency;
                    $internalTransfers[$counter]['name'] = $pAccounts[$platform][$login]['name'];
                    $internalTransfers[$counter]['ticket'] = $trans['ticket'];
                    $internalTransfers[$counter]['comment'] = $trans['comment'];
                    $internalTransfers[$counter]['profit'] = ($trans['profit']);
                    $internalTransfers[$counter]['open_time'] = $trans['open_time'];
                    $counter++;
                }
            }
        }

        if ($export) {
            return collect($internalTransfers);
        }

        $internalTransfers = ArrayPaginationHelper::paginate($request, $internalTransfers, 'open_time');

        if (in_array($user->role->name, ['agent', 'referral'])) {
            $trading_platforms = TradingPlatform::query()->whereHas('mtGroups', function ($g) use ($application_id) {
                $g->whereHas('mtAccount', function ($m) use ($application_id) {
                    $m->where('application_id', $application_id);
                });
            })->pluck('name', 'id');
        } else {
            $trading_platforms = TradingPlatform::getData(new TradingPlatform())->pluck('name', 'id');
        }

        return view('templates.crm.admin.transaction.internal_transfer', compact(
            'internalTransfers',
            'request',
            'trading_platforms',
        ));
    }

    public function exportInternalTransfer(Request $request)
    {
        try {
            ExportDataToExcelJob::dispatch(
                InternalTransferHistoryExport::class,
                get_class($this),
                'internalTransferHistory',
                $request->all(),
                fileName: 'Internal Transfers'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
