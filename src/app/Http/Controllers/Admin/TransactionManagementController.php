<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TransactionEnum;
use App\Events\Transaction\DepositApproved;
use App\Events\Transaction\DepositRejected;
use App\Events\Transaction\WithdrawalApproved;
use App\Events\Transaction\WithdrawalRejected;
use App\Helpers\ExchangeRateHelper;
use App\Helpers\FinancialInformationHelper;
use App\Helpers\LeadsAssignHelper;
use App\Helpers\MailHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Jobs\CorrectTransactionsBalanceJob;
use App\Jobs\EnableTradingAccountTradeRight;
use App\Jobs\ProcessDataExportJob;
use App\Jobs\InternalTransferHedgingJob;
use App\Libraries\CellxpertApi\Cellxpert;
use App\Libraries\Manaf\AccountsTransfer;
use App\Libraries\Manaf\OutgoingTransfer;
use App\Libraries\Manaf\TransferDepositions;
use App\Libraries\Mt5Api\MTEnDealAction;
use App\Mail\ApproveDeposit;
use App\Mail\ApproveWithdrawal;
use App\Mail\ApproveWithdrawalCheque;
use App\Mail\CreditRequestApprove;
use App\Mail\FirstDeposit;
use App\Mail\NotifyActionAssignUpdate;
use App\Mail\RejectCreditRequest;
use App\Mail\RejectDeposit;
use App\Mail\RejectInternalTransfer;
use App\Mail\RejectWithdrawal;
use App\Models\Application;
use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\AppWallet;
use App\Models\Cellxpert\Transaction as CellxpertTransaction;
use App\Models\CheckList;
use App\Models\Comment;
use App\Models\Currency;
use App\Models\EmailTagSubType;
use App\Models\ErrorLog;
use App\Models\FlagType;
use App\Models\MtAccount;
use App\Models\MtTag;
use App\Models\PageView;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayConfig;
use App\Models\Role;
use App\Models\SiteBankingDetail;
use App\Models\TradingPlatform;
use App\Models\Transaction;
use App\Models\TransactionAttachement;
use App\Models\TransactionCheckList;
use App\Models\TransactionType;
use App\Models\User;
use App\Models\Whitelabel;
use App\Payments\CliQGate2Pay;
use App\Payments\DeusXPayCrypto;
use App\Payments\GateToPay;
use App\Payments\Help2Pay;
use App\Payments\HexoPay;
use App\Payments\NewAgeCryptoPay;
use App\Repositories\Interfaces\PaymentGatewayRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\TransactionTypeRepositoryInterface;
use App\Rules\lessThanOrEqualExchange;
use App\Services\TransactionService;
use Exception;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use stdClass;

class TransactionManagementController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $user = auth()->user();

        $transactions = Transaction::query();

        $transactions->whereHas('application', fn ($a) => $a->userApplications());

        if ($request->filled('name')) {
            $name_selected = $request->get('name');
            $transactions->where(function ($q) use ($name_selected) {
                $q->whereHas('user', fn ($q) => $q->name($name_selected))
                    ->orWhereHas('application', fn ($q) => $q->whereHas('company', fn ($q) => $q->name($name_selected)));
            });
        }

        if ($request->filled('email')) {
            $transactions->whereHas('user', fn ($q) => $q->email($request->get('email')));
        }

        if ($request->filled('mt_account')) {
            $mt_account_selected = $request->get('mt_account');
            $transactions->where(function ($q) use ($mt_account_selected) {
                $q->whereHas('senderMtAccount', fn ($q) => $q->where('login', $mt_account_selected))
                    ->orWhereHas('recMtAccount', fn ($q) => $q->where('login', $mt_account_selected));
            });
        }

        if ($request->filled('type')) {
            $transactions->transactionType($request->get('type'));
        }

        if ($request->filled('regulation_entity')) {
            $regulation_entity_selected = $request->get('regulation_entity');
            $transactions->whereHas('application.affiliateWebsite.regulationEntity', fn ($q) => $q->where('id', $regulation_entity_selected));
        }

        if ($request->filled('account_manager')) {
            $transactions->whereIn('account_manager_id', $request->get('account_manager'));
        }

        if ($request->filled('department')) {
            $transactions->department($request->get('department'));
        }

        if ($request->filled('payment_gateway')) {
            $transactions->source($request->get('payment_gateway'));
        }

        if ($request->filled('created_at_from') && is_valid_date($request->get('created_at_from'))) {
            $transactions->fromDate($request->get('created_at_from'));
        }

        if ($request->filled('created_at_to') && is_valid_date($request->get('created_at_to'))) {
            $transactions->toDate($request->get('created_at_to'));
        }

        if ($request->filled('application_id')) {
            $application_id = $request->get('application_id');
            $transactions->whereHas('application', fn ($q) => $q->identifierId($application_id));
        }

        if ($request->filled('reference_id')) {
            $transactions->referenceId($request->get('reference_id'));
        }

        if (!in_array($user->role->name, Transaction::$following_roles)) {
            $transactions->whereHas('role', function ($q) use ($user) {
                if (in_array($user->role->name, Transaction::$cross_entities_roles)) {
                    $q->whereIn('name', Role::$mutual_jr_roles)->orWhere('name', $user->role->name);
                } else {
                    $q->where('name', $user->role->name);
                }
            });
        }

        if ($request->filled('app_id')) {
            $transactions->where('application_id', $request->get('app_id'));
        }

        if ($request->filled('color')) {
            $transactions->whereHas('application.lastFlagType', fn ($q) => $q->color($request->get('color')));
        }

        if ($request->filled('flag_text')) {
            $transactions->whereHas('application.lastFlagType', fn ($q) => $q->content($request->get('flag_text')));
        }

        $transactions->whereIn('status', [Transaction::STATUS_PENDING, Transaction::STATUS_PROCESSING])
            ->when($request->get('sort_by') == 'entity', fn ($q) => $q->orderBy('application.affiliateWebsite.regulationEntity.name', 'DESC'))
            ->when($request->get('sort_by') == 'payment_method', fn ($q) => $q->orderBy('paymentGateway.name', 'DESC'))
            ->when($request->get('sort_by') == 'created_at', fn ($q) => $q->orderBy('created_at', 'DESC'))
            ->when(!$request->has('sort_by'), fn ($q) => $q->latest('id'))
            ->with([
                'user.application.appType',
                'user.country.riskLevels',
                'user.application.company.country',
                'application.appRelation.followerApplication.mainUser',
                'application.appRelation.closerApplication.mainUser',
                'application.affiliateWebsite.regulationEntity',
                'application.lastFlagType.commenter',
                'lastViewer.user.application.appType',
                'accountManager.mainUser',
                'lastFlagType.commenter',
                'paymentGateway:id,name',
                'role:id,display_name',
                'transactionType:id,name',
                'reqCurrency:id,code',
                'transactionLogs.role'
            ]);

        if ($export) {
            return $transactions;
        }

        $transactions->with([
            'application.disabledApplication' => function ($disabled) {
                $disabled->select('id', 'application_id', 'comment', 'created_at');
            },
            'application.suspendedApplication' => function ($suspended) {
                $suspended->select('id', 'application_id', 'comment', 'created_at');
            },
            'application.archivedApplication' => function ($archived) {
                $archived->select('id', 'application_id', 'comment', 'created_at');
            },
        ]);

        $transactions = $transactions->paginate();

        $flag_type_colors = FlagType::COLORS;

        $payment_gateways = resolve(PaymentGatewayRepositoryInterface::class)->getAllActivePluckNameAndId();

        $departments = resolve(RoleRepositoryInterface::class)->getAllIsDepartment();

        $regulation_entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $types_strings = resolve(TransactionTypeRepositoryInterface::class)->getAllPluckNameAndId();

        $all_apps = Application::getBasedRoleApplicationsObj()->with('user');

        $account_manager = Application::getApplicationsManagers(clone $all_apps, Role::$account_manager_roles);

        return view(
            'templates.crm.admin.transactions_management.index',
            compact(
                'transactions',
                'types_strings',
                'request',
                'regulation_entities',
                'departments',
                'payment_gateways',
                'account_manager',
                'flag_type_colors'
            )
        );
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'pending_transactions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Pending Transactions'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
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
            'transactionType:id,name,key',
            'paymentGateway:id,name,slug',
            'transactionLogs',
            'transactionAttachements',
            'application.appWallet',
            'application.mtAccount',
            'senderMtAccount.mtGroup.tradingPlatform',
            'recMtAccount.mtGroup.tradingPlatform',
            'flagType',
            'viewers.user.role',
        ])->findOrFail($id);

        PageView::createView($transaction);

        $auth_user = auth()->user();

        if (!in_array($transaction->status, [0, 2]) && $auth_user->can('view-transaction')) {
            return redirect()->route('transactions.show', $id);
        }

        $check_transaction_auth = $transaction->checkRoleAccess($auth_user);

        if (!$auth_user->can('edit-manage_transaction') || !$check_transaction_auth || $transaction->status == Transaction::STATUS_PROCESSING) {
            $readonly = 'disabled';
        }

        return $this->edit($transaction, $readonly);
    }

    public function edit(Transaction $transaction, $readonly = null)
    {
        // redirect always to show page if the transaction is approved
        if (request()->route()->getActionMethod() == 'edit') {
            return redirect()->route('manage-transactions.show', $transaction->id);
        }

        $users_data = null;
        $auth_user = auth()->user();
        $user = $transaction->user;
        $check_app_auth = $transaction->hasAccess($auth_user);

        if (!$check_app_auth || !in_array($transaction->status, [0, 2])) {
            abort(403);
        }

        $statuses = Transaction::$statuses;

        $approval_workflow = TransactionEnum::getWorkflow();

        $entity = $transaction->user->application->affiliate_website_id;

        $transaction_type = $transaction->transactionType->name;

        if ($entity && isset($approval_workflow[$entity][$transaction_type])) {
            $work_flow = $approval_workflow[$entity][$transaction_type];
            $allowed_departments = $work_flow['departments'] ?? [];

            unset($statuses[Transaction::STATUS_CANCELED]);
            if ($transaction->status != Transaction::STATUS_PROCESSING) {
                unset($statuses[Transaction::STATUS_PROCESSING]);
            }

            if (count($allowed_departments) > 0) {
                $departments = Role::query()->whereIn('name', $allowed_departments)
                    ->where(fn ($x) => $x->whereJsonContains('website_ids', ['all'])->orWhereJsonContains('website_ids', (string) $entity))
                    ->where('is_department', 1)
                    ->pluck('display_name', 'id')
                    ->toArray();

                if (!in_array($auth_user->role->name, array_merge($work_flow['approval_role'], ['admin']))) {
                    unset($statuses[Transaction::STATUS_APPROVED]);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['rejectal_role'], ['admin']))) {
                    unset($statuses[Transaction::STATUS_REJECTED]);
                }

                if (!in_array($auth_user->role->name, array_merge($work_flow['suspend_role'], ['admin']))) {
                    unset($statuses[Transaction::STATUS_SUSPENDED]);
                }
            }
        } else {
            abort(401);
        }

        $currencies = Currency::query()->pluck('code', 'id')->toArray();

        $banks_gateways_names = PaymentGateway::$required_bank_gateways;

        $crypto_gateways_names = PaymentGateway::$crypto_gateways;

        $slug = $transaction->paymentGateway?->slug ?? '';

        $mt_accounts = $transaction->application->mtAccount()
            ->activeAccount()
            ->whereHas('mtGroup', fn ($g) => $g->where('account_type', 'not like', '%demo%'))
            ->get();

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

        if ($slug == 'interac') {
            $rec_currency_code = Currency::id($transaction->req_currency)->value('code');
            $exchange = [
                'from_currency' => $rec_currency_code,
                'to_currency' => Currency::$transactional_currencies[$slug],
                'transfer_amount' => $transaction->req_amount,
            ];

            $exchange_data = ExchangeRateHelper::getExchangeRate($exchange);
            if ($exchange_data['status'] == 'success') {
                $transaction->rec_amount = $exchange_data['data']['net_amount'];
                $transaction->exchange_rate = $exchange_data['data']['exchange_rate'];
                $transaction->rec_currency = Currency::code('CAD')->first();
            }
        }

        $transaction_type_id = $transaction->transaction_type_id;

        $type = str_replace(' ', '', strtolower($transaction->transactionType->name));
        $mt_tag_keys = MtTag::where('type', $type)->pluck('key', 'id')->toArray();

        if ($transaction->transactionType->key == 'internal_transfer') {
            $users_data = Transaction::getSenderAndReceiverData($transaction);
        }

        $site_banking_accounts = SiteBankingDetail::query();
        if ($transaction->application->affiliate_website_id) {
            $site_banking_accounts->whereJsonContains('websites', (string) $transaction->application->affiliate_website_id);
        }

        $types = SiteBankingDetail::$type;
        if (in_array($slug, PaymentGateway::$bank_gateways)) {
            $site_banking_accounts->whereIn('type', [$types['bank'], $types['business_bank']]);
        } elseif (in_array($slug, PaymentGateway::$exchange_gateways)) {
            $site_banking_accounts->where('type', $types['exchange']);
        } elseif (in_array($slug, PaymentGateway::$online_bank)) {
            $site_banking_accounts->where('type', $types['payid']);
        } elseif (in_array($slug, ['cliq'])) {
            $site_banking_accounts->where('type', $types['cliq']);
        }
        $site_banking_accounts = $site_banking_accounts->withAggregate('currency', 'code')->get();

        $user_front_id_path = null;
        if (in_array($transaction->transactionType->key, ['withdrawal'])) {
            $user_front_id_path = $transaction->user->userDocument?->where('type', 'id_card_1')->first()?->path;
        }

        $country = $transaction->application->affiliateWebsite?->iso == 'global' ? $user->country?->name : $user->userCitizenship?->name;
        $address = implode(', ', array_filter([$user->address, $user->city, $country]));

        $viewers = $transaction->viewers->sortByDesc('id');

        $flag_types = $transaction->flagType()->with([
            'commenter',
            'flagTypeLogs'
        ]);

        $whitelabel = null;
        if ($transaction->extra_details && array_key_exists('whitelabel_id', $transaction->extra_details)) {
            $whitelabel_id = $transaction->extra_details['whitelabel_id'];
            $whitelabel = Whitelabel::find($whitelabel_id);
        }

        return view(
            'templates.crm.admin.transactions_management.edit',
            compact(
                'transaction',
                'departments',
                'statuses',
                'currencies',
                'address',
                'banks_gateways_names',
                'crypto_gateways_names',
                'mt_accounts',
                'readonly',
                'transaction_logs',
                'comments',
                'auth_user',
                'mt_tag_keys',
                'viewers',
                'users_data',
                'site_banking_accounts',
                'user_front_id_path',
                'user',
                'flag_types',
                'whitelabel'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::with([
            'application.mainAppWallet',
            'recMtAccount.mtGroup.tradingPlatform',
            'recMtAccount.mtGroup.currency',
            'senderMtAccount.mtGroup.tradingPlatform',
            'senderMtAccount.mtGroup.currency',
            'transactionType',
            'reqCurrency',
            'recCurrency',
            'paymentGateway',
            'user.language',
            'role',
            'comments',
            'appWallet.application.exchanger:id,alias'
        ])->findOrFail($id);

        if ($transaction->source) {
            $checkListItems = CheckList::all();

            $application = $transaction->application;

            # apply the check-list mandatory validation for only who have a permission to view the check-list
            if (auth()->user()->can('view-check_list')) {
                $transactionItems = TransactionCheckList::query()
                    ->where('transaction_id', $transaction->id)
                    ->pluck('check_list_id')
                    ->toArray();
                foreach ($checkListItems as $checkListItem) {
                    if (in_array($application->affiliate_website_id, $checkListItem->entities)
                        && in_array($application->mainUser->country_id, $checkListItem->countries)
                    ) {
                        if (!in_array($checkListItem->id, $transactionItems) && $checkListItem->mandatory) {
                            $request->session()->flash('fail', trans('content.checklist_item_not_completed'));

                            return redirect()->back();
                        }
                    }
                }
            }
        }

        $auth_user = auth()->user();

        $check_app_auth = $transaction->hasAccess($auth_user);
        if (!$check_app_auth || $transaction->status != Transaction::STATUS_PENDING) {
            abort(403);
        }

        $transaction_type = TransactionType::findOrFail($transaction->transaction_type_id);
        $user = $transaction->user;

        $app_wallet = null;
        if ($user->can('access-app-wallet')) {
            $app_wallet = $transaction->application->mainAppWallet;
        }

        $transaction_status = $request->get('status');
        $margin_check = $request->get('margin_check');

        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'status' => 'required',
            'comment' => 'nullable',
            'rec_amount' => [
                'nullable',
                'numeric',
                'gte:0',
                new lessThanOrEqualExchange(),
            ],
            'rec_currency' => 'nullable',
            'exchange_rate' => 'nullable|numeric|gt:0',
            'fee' => 'nullable|numeric|gte:0',
            'fee_percentage' => 'required|numeric|gte:0',
            'mt_account' => 'nullable',
            'mt_comment' => 'nullable',
            'key' => 'nullable',
            'extra_transaction_id' => 'nullable|string|max:191',
            'margin_check' => 'nullable|numeric',
            'site_bank_id' => 'nullable|exists:site_banking_details,id',
            'notify_user' => 'nullable|string',
            'transaction_attachments' => 'nullable|array',
        ];

        if ($transaction_status == Transaction::STATUS_APPROVED && !$transaction->isWhitelabel()) {
            $rules['rec_amount'] += ['required'];
            $rules['rec_currency'] .= '|required|exists:currencies,id,deleted_at,NULL';
            $rules['exchange_rate'] .= '|required';
            $rules['fee'] .= '|required';
            $rules['site_bank_id'] .= '|sometimes|required';
        }

        if ($transaction_status == Transaction::STATUS_REJECTED || $transaction_type->key == 'deduction') {
            $rules['comment'] .= '|required|max:10000';
            $rules['key'] .= '|required';
        }

        if ($transaction_status == Transaction::STATUS_SUSPENDED) {
            $rules['comment'] .= '|required|max:10000';
            $rules['transaction_attachments'] .= '|required';
        }

        if ((in_array($transaction_type->key, ['withdrawal', 'withdrawal_correction'])
            && $request->get('refund_mt') == '1' && in_array($transaction_status, [Transaction::STATUS_REJECTED]))) {
            $rules['mt_account'] .= '|required|exists:mt_accounts,id,deleted_at,NULL';
        }

        if ($transaction->extra_transaction_id) {
            $rules['extra_transaction_id'] = 'required|' . Rule::unique('transactions', 'extra_transaction_id')->ignore($transaction->id)->withoutTrashed();
        }

        $valid_request = $this->validate(request(), $rules);

        $lock = Cache::lock('transaction_' . $transaction->id, 15);

        if (!$lock->get()) {
            $request->session()->flash('status', trans('content.transaction_already_in_progress'));

            return redirect()->back();
        }

        if (!array_key_exists('notify_user', $valid_request)) {
            $valid_request['notify_user'] = 0;
        }

        // get auth user comments on this transaction
        $comments_count = $transaction->comments()
            ->where('admin_user_id', $auth_user->id)
            ->whereHas('commenter', function ($u) {
                $u->whereHas('role', function ($r) {
                    $r->whereIn('name', ['jr-payment-analyst', 'data-analytics', 'mg-risk-management', 'mg-hedging']);
                });
            })
            ->count();

        // if user role is jr payment and not commented yet
        if (in_array($auth_user->role->name, ['jr-payment-analyst', 'data-analytics', 'mg-risk-management', 'mg-hedging']) && $comments_count <= 0) {
            $request->session()->flash('status', trans('content.comment_first'));

            $lock->release();

            return back();
        }

        $newRole = Role::query()->where('id', $valid_request['role_id'])->first();
        $new_role_name = $newRole->name;

        $origin_role_name = $transaction->role->name;
        $comment = rip_tags($valid_request['comment'] ?? $transaction->comment);

        $transaction->role_id = $valid_request['role_id'];
        $transaction->status = $valid_request['status'];
        $transaction->exchange_rate = $valid_request['exchange_rate'] ?? null;
        $transaction->fee = $valid_request['fee'] ?? null;
        $transaction->comment = $comment ?? null;
        $transaction->rec_amount = $valid_request['rec_amount'];
        $transaction->rec_currency = $valid_request['rec_currency'];
        $transaction->executed_by = $auth_user->id;
        $transaction->extra_transaction_id = $valid_request['extra_transaction_id'] ?? null;
        $transaction->site_bank_id = $valid_request['site_bank_id'] ?? null;

        if (array_key_exists('transaction_attachments', $valid_request)) {
            $attachments = $request->file('transaction_attachments');

            foreach ($attachments as $attachment) {
                $file_name = file_upload('/storage/attachments/', $attachment);
                TransactionAttachement::query()->create(['transaction_id' => $transaction->id, 'attachement' => $file_name]);
            }
        }

        if ($origin_role_name == 'jr-payment-analyst' && $new_role_name == 'sr-payment-analyst') {
            $transaction->proceed_by = $auth_user->id;
        }

        if ($transaction->isWhitelabel()) {
            $transaction->whitelabelTransaction()->update([
                'status' => $transaction->status,
            ]);
        }

        $status = 'failed';

        $user_email = $user->email;
        $user_locale = $user->language->abbreviation ?? 'en';
        $call_auto_assign = false;
        $status_message = $mt_ticket_no = null;

        $payment_source = $request->get('source');
        $payment_gateway = PaymentGateway::name($payment_source)->first();
        $slug = $payment_gateway->slug;

        switch ($transaction_type->key) {
            case 'deposit':
            case 'deposit_correction':
            case 're_fund':
            case 'bonus':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $transfer_amount = $transaction->rec_amount;
                    $from_currency = $transaction->recCurrency->code;

                    if ($transaction->recMtAccount) {
                        $to_currency = $transaction->recMtAccount->mtGroup->currency->code;
                        $to_currency_id = $transaction->recMtAccount->mtGroup->currency_id;
                    } elseif ($user->can('access-app-wallet')) {
                        $to_currency = $app_wallet->currency->code;
                        $to_currency_id = $app_wallet->currency_id;
                    } elseif ($user->can('access-mt-wallet')) {
                        $user_wallet = $transaction->application->appMtWallet()->with([
                            'mtGroup.currency:id,code',
                        ])->first();

                        $to_currency = $user_wallet->mtGroup->currency->code;
                        $to_currency_id = $user_wallet->mtGroup->currency_id;
                        $transaction->rec_mt_account_id = $user_wallet->id;
                    } else {
                        $request->session()->flash('fail', trans('content.user_doesnt_have_wallet'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $exchange_details = ExchangeRateHelper::getExchangeRate([
                        'transfer_amount' => $transfer_amount,
                        'from_currency' => $from_currency,
                        'to_currency' => $to_currency,
                    ]);

                    if ($exchange_details['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $net_amount = $exchange_details['data']['net_amount'];
                    $exchange_rate = $exchange_details['data']['exchange_rate'];

                    if ($exchange_rate) {
                        // deposit if has mt account real or wallet
                        if ($request->mt_comment) {
                            // get mt tag comment
                            $tx_comment = MtTag::query()->where('id', $request->mt_comment)->pluck('comment')->first();
                        } else {
                            $tx_comment = $transaction->transactionType->name;
                            if ($transaction->paymentGateway?->name) {
                                $tx_comment .= ' from ' . $transaction->paymentGateway->name;
                            }
                        }

                        $deposit = TransactionService::depositWalletHandler($transaction, $net_amount, $tx_comment);

                        if (array_key_exists('status', $deposit)) {
                            $status = $deposit['status'];
                            $status_message = $deposit['message'] ?? null;
                        }

                        if (array_key_exists('ticket', $deposit)) {
                            $mt_ticket_no = $deposit_no = $deposit['ticket'];
                        }

                        if ($mt_ticket_no && !$transaction->comment) {
                            $transaction->comment = "MetaTrader Ticket No: {$mt_ticket_no}";
                        }

                        $transaction->rec_amount = $net_amount;
                        $transaction->rec_currency = $to_currency_id;
                        $transaction->exchange_rate = $exchange_rate;
                    }

                    # Create Cellxpert Transaction record
                    try {
                        CellxpertTransaction::createNewTransaction($transaction);
                    } catch (Exception $e) {
                    }

                    if ($slug == 'mepspay' && $status == 'success') {
                        $appPaymentGateway = $transaction->appPaymentGateway;
                        if ($appPaymentGateway) {
                            $appPaymentGateway->verified = 1;
                            $appPaymentGateway->save();
                        }
                    }

                    if ($status == 'success') {
                        $call_auto_assign = true;

                        if ($transaction_type->key == 'deposit' && $valid_request['notify_user']) {
                            try {
                                Mail::to($user_email)->locale($user_locale)->send(new ApproveDeposit(
                                    userObj: $user,
                                    comment: $valid_request['comment'],
                                    lang: $user_locale
                                ));
                            } catch (Exception $e) {
                            }
                        }
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';

                    // Add reject comment for mepspay deposit if the card holder name mismatched with the user name.
                    if ($slug == 'mepspay') {
                        $transaction->update(['comment' => 'Card not verified']);
                    }

                    try {
                        if ($valid_request['notify_user']) {
                            Mail::to($user_email)->locale($user_locale)->send(new RejectDeposit(
                                userObj: $user,
                                comment: $valid_request['comment'],
                                lang: $user_locale
                            ));
                        }
                    } catch (Exception $e) {
                    }
                }

                break;

            case 'withdrawal':
            case 'withdrawal_correction':
                // to handle and create a withdraw request for the on the merchant account
                if (in_array($origin_role_name, Role::$js_accounting_roles) && $new_role_name != $origin_role_name) {
                    if ($slug == 'interac') {
                        $status = HexoPay::handleHexopayPayment($request, $user, $transaction);
                    } elseif ($slug == 'help2pay') {
                        $status = Help2Pay::handleHelp2payPayment($request, $user, $transaction);
                    }
                }

                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    try {
                        if ($slug == 'gate-to-pay') {
                            $tx_response = GateToPay::handleGateToPayPayment($request, $user, $transaction, $payment_gateway);

                            $status = $tx_response['status'];
                            $status_message = $tx_response['message'];

                            $transaction->extra_transaction_id = $tx_response['transactionId'];
                        } elseif ($slug == 'new-age-crypto') {
                            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                                slug: $slug,
                                affiliateName: $user->application->affiliateWebsite->name
                            );

                            $withdrawResponse = resolve(NewAgeCryptoPay::class, [
                                'paymentConfig' => $paymentConfig
                            ])->withdraw($transaction);

                            $status = $withdrawResponse['status'];
                            $status_message = $withdrawResponse['message'];
                        } elseif ($slug == 'deus-x-pay') {
                            $paymentConfig = PaymentGatewayConfig::getPaymentGatewayConfig(
                                slug: $slug,
                                affiliateName: $user->application->affiliateWebsite->name
                            );

                            $withdrawResponse = resolve(DeusXPayCrypto::class, [
                                'paymentConfig' => $paymentConfig
                            ])->withdraw($transaction);

                            $status = $withdrawResponse['status'];
                            $status_message = $withdrawResponse['message'];

                            if ($status == 'success') {
                                $transaction->status = Transaction::STATUS_PROCESSING;
                            }
                        } elseif ($slug == 'cliq-g2p') {
                            $response = resolve(CliQGate2Pay::class)->processTransfer(
                                transaction: $transaction,
                            );

                            $status = $response['status'];
                            $status_message = $response['message'];

                            $transaction->extra_transaction_id = $response['transactionId'] ?? null;
                        } else {
                            $status = 'success';
                        }

                        if ($status == 'success') {
                            if ($slug == 'cheque') {
                                Mail::to($user_email)->locale($user_locale)->send(new ApproveWithdrawalCheque(
                                    user:$user,
                                    comment:$valid_request['comment'],
                                    lang:$user_locale
                                ));
                            } else {
                                Mail::to($user_email)->locale($user_locale)->send(new ApproveWithdrawal(
                                    userObj:$user,
                                    comment:$valid_request['comment'],
                                    lang:$user_locale,
                                    transaction: $transaction
                                ));
                            }

                            # Create Cellxpert Transaction record
                            try {
                                CellxpertTransaction::createNewTransaction($transaction);
                            } catch (Exception $e) {
                            }
                        }
                    } catch (Exception $e) {
                        ErrorLog::query()->create([
                            'user_id' => $user->id,
                            'application_id' => $user->application_id,
                            'table_name' => 'transactions',
                            'error' => $e,
                            'ip_address' => ip_address(),
                            'request' => json_encode($request->request->all()),
                        ]);
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    // re fund to mt account
                    $transfer_amount = $transaction->req_amount;

                    $from_currency = Currency::query()->where('id', $transaction->req_currency)->value('code');

                    // if the user has requested a withdrawal from mt account
                    if ($transaction->senderMtAccount) {
                        $mt_account_details = MtAccount::getUserMtWalletAccount($user)->first();
                        $to_currency = $mt_account_details->mtGroup->currency->code;

                        $exchange_details = ExchangeRateHelper::getExchangeRate([
                            'transfer_amount' => $transfer_amount,
                            'from_currency' => $from_currency,
                            'to_currency' => $to_currency,
                        ]);

                        // exchange rate is exist
                        if ($exchange_details['status'] == 'success') {
                            $net_amount = $exchange_details['data']['net_amount'];

                            $status = TransactionService::mtDeposit($mt_account_details->id, $net_amount, 'Auto Re-deposit');
                            if ($status && array_key_exists('status', $status)) {
                                $status = $status['status'];
                            } else {
                                $status = 'failed';
                            }
                        }
                    } else {
                        // if the user
                        $to_currency = $app_wallet?->currency?->code;

                        if ($to_currency) {
                            $exchange_details = ExchangeRateHelper::getExchangeRate([
                                'transfer_amount' => $transfer_amount,
                                'from_currency' => $from_currency,
                                'to_currency' => $to_currency,
                            ]);

                            if ($exchange_details['status'] == 'success') {
                                $net_amount = $exchange_details['data']['net_amount'];
                                $status = TransactionService::walletDeposit($app_wallet, $net_amount);
                            } else {
                                $status = 'failed';
                            }
                        } else {
                            $status = 'failed';
                        }
                    }

                    if ($status && $status == 'success' && $valid_request['notify_user']) {
                        try {
                            Mail::to($user_email)->locale($user_locale)->send(new RejectWithdrawal(
                                userObj:$user,
                                comment:$valid_request['comment'],
                                lang:$user_locale
                            ));
                        } catch (Exception $e) {
                        }
                    }
                }

                break;

            case 'deduction':
                $status = 'success';

                break;

            case 'internal_transfer':
                $transaction->status = (in_array($transaction_type->key, TransactionType::$queueable) && $valid_request['status'] == '1') ? '2' : $valid_request['status'];
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $status = 'success';
                } elseif ($transaction->status == Transaction::STATUS_PROCESSING) {
                    dispatch(new InternalTransferHedgingJob($transaction, $margin_check));

                    $status = 'success';
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $transaction->status = Transaction::STATUS_REJECTED;

                    try {
                        if ($valid_request['notify_user']) {
                            Mail::to($user_email)->locale($user_locale)->send(
                                new RejectInternalTransfer(
                                    $transaction->senderMtAccount?->login,
                                    $transaction->recMtAccount?->login,
                                    $transaction->rec_amount,
                                    $transaction->reqCurrency->code,
                                    $transaction
                                )
                            );
                        }
                    } catch (Exception $e) {
                    }

                    $status = 'success';
                }

                $request->session()->flash('success', trans('content.updated_successfully'));

                break;

            case 'mt_withdraw_to_wallet':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $withdraw_status = TransactionService::mtWithdraw($transaction->sender_mt_account_id, $transaction->req_amount);
                    if ($withdraw_status['status'] == 'success') {
                        $exchange_details = ExchangeRateHelper::getExchangeRate([
                            'transfer_amount' => $transaction->req_amount,
                            'from_currency' => $transaction->senderMtAccount->mtGroup->currency->code,
                            'to_currency' => $app_wallet->currency->code,
                        ]);

                        if ($exchange_details['status'] == 'success') {
                            $net_deposit_amount = $exchange_details['data']['net_amount'];
                            $status = TransactionService::walletDeposit($app_wallet, $net_deposit_amount);
                        } else {
                            $request->session()->flash('fail', $exchange_details['message']);
                        }
                    } else {
                        $request->session()->flash('fail', $withdraw_status['message']);

                        $lock->release();

                        return redirect()->back();
                    }
                } else {
                    $request->session()->flash('success', trans('content.updated_successfully'));
                }

                break;

            case 'mt_deposit_from_wallet':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                } else {
                    $request->session()->flash('success', trans('content.updated_successfully'));
                }

                $status = 'success';

                break;

            case 'whitelabel_deposit':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    try {
                        $whitelabel = Whitelabel::query()
                            ->where('id', $transaction->extra_details['whitelabel_id'])
                            ->first();

                        $tradingPlatformId = $transaction->extra_details['whitelabel_trading_platform_id'];
                        $tradingPlatformName = $transaction->extra_details['whitelabel_trading_platform_name'];

                        $cash_account = $whitelabel->whitelabelTradingPlatforms()
                            ->where('trading_platform_id', $tradingPlatformId)
                            ->pluck('cash_account')
                            ->first();

                        $cash_withdraw = null;

                        // deposit >> withdraw from cash if exists and deposit to the other account
                        // we set cash_account_status to  true by default so we can handle the case if the cash account is not exist
                        if ($cash_account) {
                            $fromComment = 'To ' . $transaction->extra_details['whitelabel_account_number'] . ' #' . $tradingPlatformName;

                            // if exists, try to withdraw from it
                            $cash_withdraw = TransactionService::mtWhitelabelWithdraw(
                                loginNumber: $cash_account,
                                tradingPlatform: $tradingPlatformName,
                                amount: $transaction->req_amount,
                                whitelabelId: $transaction->extra_details['whitelabel_id'],
                                comment: $fromComment,
                                tradingPlatformId: $tradingPlatformId,
                                ignoreMarginCheck: 1
                            );

                            if ($cash_withdraw && array_key_exists('status', $cash_withdraw)) {
                                $status = $cash_withdraw['status'];

                                if ($status != 'success') {
                                    $status_message = $cash_withdraw['message'];
                                }
                            }
                        }

                        if (!$cash_account || ($cash_account && $status == 'success')) {
                            $toComment = null;
                            if ($cash_account && $cash_withdraw) {
                                $withdrawTicketNumber = $cash_withdraw['ticket'];
                                $toComment = "WL Deposit #$tradingPlatformName #$withdrawTicketNumber";
                            }

                            $cash_deposit = TransactionService::mtWhitelabelDeposit(
                                loginNumber: $transaction->extra_details['whitelabel_account_number'],
                                tradingPlatform: $transaction->extra_details['whitelabel_trading_platform_name'],
                                amount: $transaction->req_amount,
                                whitelabelId: $transaction->extra_details['whitelabel_id'],
                                tradingPlatformId: $transaction->extra_details['whitelabel_trading_platform_id'],
                                comment: $toComment
                            );

                            if ($cash_deposit && array_key_exists('status', $cash_deposit)) {
                                $status = $cash_deposit['status'];
                                if ($status != 'success') {
                                    $status_message = $cash_deposit['message'];

                                    if ($cash_account && $status == 'success') {
                                        TransactionService::mtWhitelabelDeposit(
                                            loginNumber: $cash_account,
                                            tradingPlatform: $tradingPlatformName,
                                            amount: $transaction->req_amount,
                                            comment: 'Auto Re-deposit',
                                            whitelabelId: $transaction->extra_details['whitelabel_id'],
                                            tradingPlatformId: $tradingPlatformId,
                                        );
                                    }
                                } else {
                                    Mail::to($user_email)->locale($user_locale)->send(new ApproveDeposit(
                                        userObj:$user,
                                        comment:$valid_request['comment'],
                                        lang:$user_locale
                                    ));
                                }
                            }
                        }
                    } catch (Exception $e) {
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;

            case 'whitelabel_withdrawal':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    try {
                        $whitelabel = Whitelabel::query()
                            ->where('id', $transaction->extra_details['whitelabel_id'])
                            ->first();

                        $tradingPlatformId = $transaction->extra_details['whitelabel_trading_platform_id'];
                        $tradingPlatformName = $transaction->extra_details['whitelabel_trading_platform_name'];

                        $cash_account = $whitelabel->whitelabelTradingPlatforms()
                            ->where('trading_platform_id', $tradingPlatformId)
                            ->pluck('cash_account')
                            ->first();

                        // withdraw from the trading
                        $fromComment = null;
                        if ($cash_account) {
                            $fromComment = "WL Withdrawal #$tradingPlatformName";
                        }

                        $trading_withdraw = TransactionService::mtWhitelabelWithdraw(
                            loginNumber: $transaction->extra_details['whitelabel_account_number'],
                            tradingPlatform: $transaction->extra_details['whitelabel_trading_platform_name'],
                            amount: $transaction->req_amount,
                            whitelabelId: $transaction->extra_details['whitelabel_id'],
                            tradingPlatformId: $transaction->extra_details['whitelabel_trading_platform_id'],
                            comment: $fromComment,
                        );

                        if ($trading_withdraw && array_key_exists('status', $trading_withdraw)) {
                            $status = $trading_withdraw['status'];

                            if ($status != 'success') {
                                $status_message = $trading_withdraw['message'];
                            }
                        }

                        if ($cash_account && $status == 'success') {
                            $toComment = null;
                            if ($trading_withdraw) {
                                $withdrawTicketNumber = $trading_withdraw['ticket'];
                                $toComment = 'From ' . $transaction->extra_details['whitelabel_account_number'] . ' #' . $tradingPlatformName . ' #' . $withdrawTicketNumber;
                            }

                            // deposit to the cash account
                            $cash_deposit = TransactionService::mtWhitelabelDeposit(
                                loginNumber: $cash_account,
                                tradingPlatform: $tradingPlatformName,
                                amount: $transaction->req_amount,
                                whitelabelId: $transaction->extra_details['whitelabel_id'],
                                comment: $toComment,
                                tradingPlatformId: $tradingPlatformId,
                            );

                            if ($cash_deposit && array_key_exists('status', $cash_deposit)) {
                                $status = $cash_deposit['status'];

                                if ($status != 'success') {
                                    $status_message = $cash_deposit['message'];

                                    // re-deposit
                                    TransactionService::mtWhitelabelDeposit(
                                        loginNumber: $transaction->extra_details['whitelabel_account_number'],
                                        tradingPlatform: $transaction->extra_details['whitelabel_trading_platform_name'],
                                        amount: $transaction->req_amount,
                                        comment: 'Auto Re-deposit',
                                        whitelabelId: $transaction->extra_details['whitelabel_id'],
                                        tradingPlatformId: $transaction->extra_details['whitelabel_trading_platform_id'],
                                    );
                                }
                            }
                        }

                        if ($status == 'success') {
                            Mail::to($user_email)->locale($user_locale)->send(new ApproveWithdrawal(
                                userObj:$user,
                                comment:$valid_request['comment'],
                                lang:$user_locale,
                                transaction: $transaction
                            ));
                        }
                    } catch (Exception $e) {
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;

            case 'whitelabel_internal_transfer':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $extra_details = $transaction->extra_details;
                    if ($extra_details
                        && array_key_exists('whitelabel_id', $extra_details)
                        && array_key_exists('trading_platform_id', $extra_details)
                    ) {
                        $whitelabel_id = $extra_details['whitelabel_id'];
                        $whitelabel = Whitelabel::query()->where('id', $whitelabel_id)->first();
                        if ($whitelabel) {
                            $tradingPlatformName = TradingPlatform::query()->where('id', $extra_details['trading_platform_id'])->value('name');

                            $transfer = TransactionService::mtWhitelabelInternalTransfer(
                                whitelabelId: $whitelabel_id,
                                senderMtLogin: $extra_details['sender_mt_login'],
                                receiverMtLogin: $extra_details['receiver_mt_login'],
                                amount: $transaction->req_amount,
                                tradingPlatform: $tradingPlatformName,
                                tradingPlatformId: $extra_details['trading_platform_id'],
                            );

                            if ($transfer && array_key_exists('status', $transfer)) {
                                $status = $transfer['status'];
                            }
                        }
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;

            case 'request_credit':
                // requested currency
                $currency = Currency::query()->where('id', $transaction->req_currency)->value('code');
                // get mt login
                $receiver_account = MtAccount::query()->where('id', $transaction->rec_mt_account_id)->first();

                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $deposit_status = TransactionService::mtCredit($transaction->rec_mt_account_id, $transaction->req_amount);
                    $status = $deposit_status['status'];

                    if ($status == 'success') {
                        try {
                            Mail::to($user->email)
                                ->locale($user_locale)
                                ->send(new CreditRequestApprove($transaction, $currency, $receiver_account->login));
                        } catch (Exception $e) {
                        }
                    } else {
                        $request->session()->flash('fail', $deposit_status['message']);

                        $lock->release();

                        return redirect()->back();
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $transaction->status = Transaction::STATUS_REJECTED;

                    try {
                        if ($valid_request['notify_user']) {
                            Mail::to($user_email)->locale($user_locale)->send(new RejectCreditRequest($transaction, $currency, $receiver_account->login, $request['comment']));
                        }
                    } catch (Exception $e) {
                    }

                    $status = 'success';
                }

                $request->session()->flash('success', trans('content.updated_successfully'));

                break;

            case 'withdraw_to_wallet':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $receiver = $transaction->appWallet->application->mainUser ?? $transaction->recMtAccount->application->mainUser;

                    $transaction_type = TransactionType::query()->where('key', 'deposit_from_wallet')->first();

                    // sender app wallet
                    $app_wallet_id = $transaction->application->mainAppWallet?->id;

                    $assigned_role = Role::assigneeBasedWorkflow(
                        category: 'transaction',
                        type: $transaction_type->name,
                        affiliate_website_id: $user->application->affiliate_website_id,
                    );

                    $receiver_mt_wallet = null;
                    // receiver app wallet
                    $receiver_wallet = $transaction->appWallet()->with('currency')->first();
                    if ($receiver_wallet) {
                        // deposit into client wallet
                        $status = TransactionService::walletDeposit($receiver_wallet, $transaction->rec_amount);
                    } else {
                        // deposit into client mt wallet account
                        $receiver_mt_wallet = MtAccount::getUserMtWalletAccount($receiver)->first();
                        $fund_deposit = TransactionService::mtDeposit($receiver_mt_wallet->id, $transaction->rec_amount, 'Deposit');
                        if ($fund_deposit && array_key_exists('status', $fund_deposit)) {
                            $status = $status['status'];
                        }
                    }

                    if ($status == 'success') {
                        // create deposit from wallet for client
                        Transaction::query()->create([
                            'application_id' => $receiver->application_id,
                            'account_manager_id' => $receiver->application->getAccountManager()?->id,
                            'user_id' => $receiver->id,
                            'transaction_type_id' => $transaction_type->id,
                            'source' => $request->app_payment_id,
                            'app_payment_id' => $request->account_number ?? null,
                            'req_amount' => $transaction->req_amount,
                            'req_currency' => $transaction->req_currency,
                            'rec_amount' => $transaction->rec_amount,
                            'rec_currency' => $transaction->rec_currency,
                            'role_id' => $assigned_role->id,
                            'exchange_rate' => $transaction->exchange_rate,
                            'executed_by' => auth()->id(),
                            'ip_address' => ip_address(),
                            'rec_mt_account_id' => $receiver_mt_wallet->id ?? null,
                            'status' => Transaction::STATUS_APPROVED,
                            'app_wallet_id' => $app_wallet_id ?? null,
                        ]);
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $sender = $transaction->application;
                    $sender_wallet = $sender->mainAppWallet;
                    if ($sender_wallet) {
                        // deposit into agent mt wallet account
                        $status = TransactionService::walletDeposit($sender_wallet, $transaction->req_amount);
                    } else {
                        // deposit into agent mt wallet account
                        $sender_mt_wallet = MtAccount::getUserMtWalletAccount($sender->mainUser)->first();
                        $fund_deposit = TransactionService::mtDeposit($sender_mt_wallet->id, $transaction->req_amount, 'Deposit');
                        if ($fund_deposit && array_key_exists('status', $fund_deposit)) {
                            $status = $status['status'];
                        }
                    }
                } elseif ($transaction->status == Transaction::STATUS_PENDING) {
                    $status = 'success';
                }

                break;

            case 'deposit_to_wallet':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $amount = $transaction->rec_amount;
                    // mt wallet
                    if ($transaction->rec_mt_account_id) {
                        $status = TransactionService::mtDeposit($transaction->rec_mt_account_id, $amount);
                        if ($status && array_key_exists('status', $status)) {
                            $status = $status['status'];
                        }
                        // e wallet
                    } else {
                        $user_wallet = $transaction->application->mainAppWallet;
                        $status = TransactionService::walletDeposit($user_wallet, $amount);
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;

            case 'withdraw_from_wallet':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $amount = $transaction->rec_amount;
                    if ($transaction->rec_mt_account_id) {
                        $status = TransactionService::mtDeposit($transaction->rec_mt_account_id, $amount);
                        if ($status && array_key_exists('status', $status)) {
                            $status = $status['status'];
                        }
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;

            case 'commission':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $amount = $transaction->rec_amount;
                    if ($transaction->rec_mt_account_id) {
                        $status = TransactionService::mtDeposit($transaction->rec_mt_account_id, $amount);
                        if ($status && array_key_exists('status', $status)) {
                            $status = $status['status'];
                        }
                    } elseif ($transaction->application->mainAppWallet) {
                        $status = TransactionService::walletDeposit($transaction->application->mainAppWallet, $amount);
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;
            case 'client_withdrawal_to_exchanger':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    // deposit to the receiver

                    // get the receiver app wallet
                    $receiver_wallet = AppWallet::query()->where('id', $transaction->app_wallet_id)
                        ->with([
                            'application.mainUser',
                        ])
                        ->withAggregate('currency', 'code')
                        ->first();

                    // exchange the amount to the receiver wallet
                    $exchange_data = ExchangeRateHelper::getExchangeRate([
                        'transfer_amount' => $transaction->rec_amount,
                        'from_currency' => $transaction->recCurrency->code,
                        'to_currency' => $receiver_wallet->currency_code,
                    ]);

                    if ($exchange_data['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $net_amount = $exchange_data['data']['net_amount'];
                    $exchange_rate = $exchange_data['data']['exchange_rate'];

                    $status = TransactionService::walletDeposit($receiver_wallet, $net_amount);
                    if ($status != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $transaction_type_id = TransactionType::query()->where('key', 'client_deposit_to_exchanger')->value('id');

                    $sender_wallet_id = AppWallet::query()->where('application_id', $transaction->application_id)->value('id');

                    Transaction::query()->create([
                        'application_id' => $receiver_wallet->application_id,
                        'account_manager_id' => $receiver_wallet->application->getAccountManager()?->id,
                        'user_id' => $receiver_wallet->application->mainUser->id,
                        'transaction_type_id' => $transaction_type_id,
                        'req_amount' => $transaction->req_amount,
                        'req_currency' => $transaction->req_currency,
                        'rec_amount' => $net_amount,
                        'rec_currency' => $receiver_wallet->currency_id,
                        'role_id' => auth()->user()->role_id,
                        'exchange_rate' => $exchange_rate,
                        'executed_by' => auth()->id(),
                        'ip_address' => ip_address(),
                        'status' => Transaction::STATUS_APPROVED,
                        'app_wallet_id' => $sender_wallet_id ?? null,
                        'fee' => 0,
                    ]);
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    // refund the amount to the sender app wallet
                    // get the sender app wallet
                    $sender_wallet = AppWallet::query()->where('application_id', $transaction->application_id)->withAggregate('currency', 'code')->first();

                    // exchange the amount to the sender wallet
                    $exchange_data = ExchangeRateHelper::getExchangeRate([
                        'transfer_amount' => $transaction->req_amount,
                        'from_currency' => $transaction->reqCurrency->code,
                        'to_currency' => $sender_wallet->currency_code,
                    ]);

                    if ($exchange_data['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $net_amount = $exchange_data['data']['net_amount'];

                    $status = TransactionService::walletDeposit($sender_wallet, $net_amount);
                }

                // no break
            case 'cellxpert_deposit':
                $amount = $transaction->req_amount;
                $cellxpertWallet = $transaction->application->cellxpertApplication;

                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    $exchange_data = ExchangeRateHelper::getExchangeRate([
                        'from_currency' => 'USD',
                        'to_currency' => $transaction->recMtAccount->mtGroup->currency->code ?? $transaction->appWallet->currency->code,
                        'transfer_amount' => $amount,
                    ]);

                    if ($exchange_data['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                        $lock->release();

                        return redirect()->back();
                    }

                    $net_amount = $exchange_data['data']['net_amount'];
                    $exchange_rate = $exchange_data['data']['exchange_rate'] ?? 1;

                    # deposit into wallet
                    if ($transaction->rec_mt_account_id) {
                        $status = TransactionService::mtDeposit($transaction->rec_mt_account_id, $net_amount);
                        if ($status && array_key_exists('status', $status)) {
                            $status = $status['status'];
                        }
                    } elseif ($transaction->application->mainAppWallet) {
                        $status = TransactionService::walletDeposit($transaction->application->mainAppWallet, $net_amount);
                    }

                    if ($status == 'success') {
                        Cellxpert::addPayment([
                            'command' => 'addpayment',
                            'api_username' => config('services.cellxpert.api_username'),
                            'api_password' => config('services.cellxpert.api_password'),
                            'affiliateId' => $transaction->application->cellxpertApplication->affiliate_id,
                            'pdate' => now()->format('Y/m/d'),
                            'pAmount' => $amount,
                            'pDetails' => 'Payment of ' . now()->format('m/d/Y'),
                        ]);
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = TransactionService::commissionWalletDeposit($cellxpertWallet, $amount);
                }

                break;
            case 'mt_re_fund':
                if ($transaction->status == Transaction::STATUS_APPROVED) {
                    // exchange from requested currency to meta trader currency (always USD)
                    $exchange_data = ExchangeRateHelper::getExchangeRate([
                        'transfer_amount' => $transaction->rec_amount,
                        'from_currency' => $transaction->recCurrency?->code,
                        'to_currency' => $transaction->recMtAccount->mtGroup->currency->code,
                    ]);

                    if ($exchange_data['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));
                        $lock->release();

                        return redirect()->back();
                    }

                    $reFundAmount = $exchange_data['data']['net_amount'];

                    $depositStatus = TransactionService::mtDeposit(
                        mt_account_id: $transaction->rec_mt_account_id,
                        amount: $reFundAmount,
                        comment: 'Refund Secure Start by INGOT',
                        type: MTEnDealAction::DEAL_CORRECTION,
                    );

                    if ($depositStatus['status'] != 'success') {
                        $request->session()->flash('fail', trans('content.failed'));
                        $lock->release();

                        return redirect()->back();
                    }

                    if (array_key_exists('status', $depositStatus) && $depositStatus['status'] == 'success') {
                        $transaction->status = Transaction::STATUS_APPROVED;
                        $status = 'success';
                    }
                } elseif ($transaction->status == Transaction::STATUS_REJECTED) {
                    $status = 'success';
                }

                break;
        }

        if ($status && $status == 'success' || in_array($transaction->status, [Transaction::STATUS_PENDING, Transaction::STATUS_SUSPENDED])) {
            $transaction->save();

            try {
                // send notification email when transfer
                if ($newRole?->department_email
                    && isset($valid_request['role_id']) && $transaction_status == Transaction::STATUS_PENDING
                    && $transaction->wasChanged('role_id')
                ) {
                    Mail::to($newRole->department_email)->send(new NotifyActionAssignUpdate($transaction));
                }
            } catch (Exception $e) {
            }

            TransactionService::transferDepositToFirstRealAccount($transaction);

            if ($transaction_type->key == 'deposit') {
                try {
                    # If first deposit && client under jsc regulation, notify CS department
                    if ($transaction->isFirstDeposit()) {
                        $cs_email = site_config('site_support_email');
                        Mail::to($cs_email)->locale('en')->send(new FirstDeposit($user, $transaction));
                    }

                    if (isset($call_auto_assign) && $call_auto_assign) {
                        # assign lead to retention
                        LeadsAssignHelper::autoAssignRetention(
                            $transaction->application_id,
                            $transaction->user->country_id,
                            $transaction->application->app_type_id,
                            $transaction->user->citizenship_id,
                            $transaction->user->pref_lang
                        );
                    }
                } catch (Exception $e) {
                }

                try {
                    // if the client register from mobile app, enable trading accounts
                    if ($user->isMobileReferral()) {
                        EnableTradingAccountTradeRight::dispatch($user);
                    }
                } catch (Exception $e) {
                }
            }

            // integration with manaf
            if ($transaction->status == Transaction::STATUS_APPROVED
                && $transaction->appPayment?->slug != 'cheque'
                && $transaction->application->isEligibleForManaf()) {
                $transactions_number = [
                    'deposit' => $deposit_no ?? null,
                    'withdraw' => $withdrawal_no ?? null,
                ];

                $transactionObj = new stdClass();
                $transactionObj->transaction = $transaction;
                $transactionObj->transactions_number = $transactions_number;

                match ($transaction_type->key) {
                    'deposit' => $this->integrationWithManaf(class: TransferDepositions::class, object: $transaction, method: 'transferDepositionByTradeNumber'),
                    'withdrawal' => $this->integrationWithManaf(class: OutgoingTransfer::class, object: $transaction, method: 'outgoingTransferByTradeNumber'),
                    'deposit_to_wallet', 'withdraw_from_wallet' => $this->integrationWithManaf(class: AccountsTransfer::class, object: $transactionObj, method: 'transferByTradeNumbers'),
                    default => null
                };
            }

            match ($transaction->status) {
                Transaction::STATUS_APPROVED => match ($transaction_type->key) {
                    'deposit' => DepositApproved::dispatch($transaction),
                    'withdrawal' => WithdrawalApproved::dispatch($transaction),
                    default => null
                },
                Transaction::STATUS_REJECTED => match ($transaction_type->key) {
                    'deposit' => DepositRejected::dispatch($transaction),
                    'withdrawal' => WithdrawalRejected::dispatch($transaction),
                    default => null
                },
                default => null
            };

            if ($transaction->status == Transaction::STATUS_PROCESSING) {
                $request->session()->flash('info', trans('content.tx_process_started'));
            } else {
                $request->session()->flash('success', trans('content.updated_successfully'));
            }

            // send a notification to management
            if (in_array($transaction->status, [Transaction::STATUS_APPROVED, Transaction::STATUS_REJECTED])) {
                try {
                    MailHelper::sendTransactionNotification($transaction);
                } catch (Exception $e) {
                }
            }
        } elseif ($status && $status != 'success') {
            $request->session()->flash('fail', $status_message ?? trans('content.failed'));
        }

        $lock->release();

        return redirect()->route('manage-transactions.index');
    }

    public function destroy(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        $auth_user = auth()->user();

        $check_app_auth = $transaction->hasAccess($auth_user);
        if (!$check_app_auth) {
            abort(403);
        }

        $transaction->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function create(Request $request)
    {
        $user = null;
        if ($request->user_id) {
            $user = User::find(request()->user_id);
        }

        if (!old('user_id')) {
            session()->forget('user');
        }

        return view('templates.crm.admin.transactions_management.create', compact('user'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $user = User::query()->where('id', $request->user_id)->with([
            'application.mainAppWallet.currency',
            'application.appMtWallet.mtGroup.currency',
            'application.appMtWallet.metaTraderRealAccount',
        ])->firstOrFail();

        $transaction_type = TransactionType::query()->where('id', $request->transaction_type)->firstOrFail();

        $net_amount = 0;
        $mt_account = null;
        $ticket_no = null;

        $user_wallet = ($user->application->mainAppWallet ?? $user->application->appMtWallet) ?? null;

        if (!empty($request->mt_account_id)) {
            $mt_account = MtAccount::query()->where('id', $request->mt_account_id)->with('mtGroup.currency')->first();
        }

        if ($request->req_currency) {
            $req_currency_code = Currency::query()->where('id', $request->req_currency)->value('code');
        } else {
            $req_currency_code = $user_wallet?->currency_id ?? $user_wallet->mtGroup->currency_id;
        }

        // agent wallet transactions
        if (in_array($transaction_type->name, Transaction::$wallet_transactions)) {
            if (in_array($transaction_type->name, [Transaction::MT_DEPOSIT_FROM_WALLET, Transaction::WITHDRAW_FROM_WALLET])) {
                $is_to_wallet = false;
                $default_mt_account = MtAccount::query()->activeAccount()
                    ->where('application_id', $user->application_id)
                    ->where('id', $request->mt_account_id)
                    ->with('mtGroup.currency')
                    ->first();
                $to_currency = $default_mt_account?->mtGroup->currency;
            } elseif (in_array($transaction_type->name, [Transaction::MT_WITHDRAW_TO_WALLET, Transaction::WITHDRAW_TO_WALLET, Transaction::DEPOSIT_TO_WALLET])) {
                $is_to_wallet = true;
                $to_currency = $user_wallet?->currency ?? $mt_account->mtGroup->currency;
            }

            $ex_rate = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $request->req_amount,
                'from_currency' => $req_currency_code,
                'to_currency' => $to_currency->code,
            ]);

            if ($ex_rate['status'] == 'success') {
                $net_amount = $ex_rate['data']['net_amount'];
                $exchange_rate = $ex_rate['data']['exchange_rate'];
                $fund_deduction = 'failed';

                if ($is_to_wallet) {
                    // From MT Account to Wallet
                    $mt_deduction = TransactionService::mtWithdraw($mt_account->id, $request->req_amount, 'Withdrawal');
                    if ($mt_deduction && array_key_exists('status', $mt_deduction)) {
                        $fund_deduction = $mt_deduction['status'];
                        $message = $mt_deduction['message'];

                        if ($fund_deduction != 'success') {
                            $request->session()->flash('fail', $message ?? trans('content.cant_process_your_transaction'));

                            return redirect()->back();
                        }

                        if ($fund_deduction == 'success' && array_key_exists('ticket', $mt_deduction)) {
                            $ticket_no = $mt_deduction['ticket'];
                        }
                    }
                } else {
                    // From Wallet to MT Account
                    if ($net_amount > $user_wallet->balance) {
                        $request->session()->flash('fail', trans('content.no_enough_amount'));

                        return redirect()->back();
                    }

                    $fund_deduction = TransactionService::walletWithdraw($user_wallet, $request->req_amount);
                    if ($fund_deduction != 'success') {
                        $message = $fund_deduction['message'];
                        $request->session()->flash('fail', $message ?? trans('content.cant_process_your_transaction'));

                        return redirect()->back();
                    }
                }
            } else {
                $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                return redirect()->back();
            }

            $rec_mt_account_id = $request->mt_account_id && in_array($transaction_type->name, [
                Transaction::DEPOSIT,
                Transaction::WITHDRAW_FROM_WALLET,
            ]) ? $request->mt_account_id : null;

            $sender_mt_account_id = $request->mt_account_id && in_array($transaction_type->name, [
                Transaction::WITHDRAW,
                Transaction::DEPOSIT_TO_WALLET,
            ]) ? $request->mt_account_id : null;
        } elseif ($transaction_type->name == 'Held') {
            $wallet_balance = $user_wallet?->balance ?? $user_wallet?->metaTraderRealAccount?->balance;

            if ($wallet_balance && $request->req_amount > $wallet_balance) {
                $request->session()->flash('fail', $message ?? trans('content.cant_process_your_transaction'));

                return redirect()->back();
            }

            $request->req_currency = $user_wallet?->currency_id ?? $user_wallet->mtGroup->currency_id;
        } else {
            $to_currency = $user_wallet?->currency ?? $mt_account?->mtGroup->currency;

            $ex_rate = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $request->req_amount,
                'from_currency' => $req_currency_code,
                'to_currency' => $to_currency->code,
            ]);

            if ($ex_rate['status'] == 'success') {
                $net_amount = $ex_rate['data']['net_amount'];
                $exchange_rate = $ex_rate['data']['exchange_rate'];

                $fund_deduction = 'failed';

                if (in_array($transaction_type->key, ['withdrawal', 'withdrawal_correction'])) {
                    $message = null;
                    if ($user->can('access-app-wallet')) {
                        if ($net_amount <= $user_wallet->balance) {
                            $fund_deduction = TransactionService::walletWithdraw($user_wallet, $net_amount);
                        } else {
                            $request->session()->flash('fail', $message ?? trans('content.no_enough_amount'));

                            return redirect()->back();
                        }
                    } else {
                        $mt_deduction = TransactionService::mtWithdraw($request->mt_account_id, $net_amount, 'Withdrawal');
                        if ($mt_deduction && array_key_exists('status', $mt_deduction)) {
                            $fund_deduction = $mt_deduction['status'];
                            $message = $mt_deduction['message'];

                            if ($fund_deduction == 'success' && array_key_exists('ticket', $mt_deduction)) {
                                $ticket_no = $mt_deduction['ticket'];
                            }
                        }
                    }

                    if ($fund_deduction != 'success') {
                        $request->session()->flash('fail', $message ?? trans('content.cant_process_your_transaction'));

                        return redirect()->back();
                    }
                }
            } else {
                $request->session()->flash('fail', trans('content.cant_get_the_exchange_rate'));

                return redirect()->back();
            }

            $rec_mt_account_id = $request->mt_account_id && $transaction_type->name == 'Deposit' ? $request->mt_account_id : null;
            $sender_mt_account_id = $request->mt_account_id && $transaction_type->name == 'Withdrawal' ? $request->mt_account_id : null;
        }

        $assigned_role = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application->affiliate_website_id,
        );

        $transaction = Transaction::query()->create([
            'application_id' => $user->application_id,
            'account_manager_id' => $user->application->getAccountManager()?->id,
            'user_id' => $user->id,
            'transaction_type_id' => $transaction_type->id,
            'source' => $request->app_payment_id,
            'app_payment_id' => $request->account_number ?? null,
            'req_amount' => $request->req_amount,
            'req_currency' => $request->req_currency ?? null,
            'rec_amount' => $net_amount,
            'rec_currency' => $to_currency->id ?? null,
            'role_id' => $assigned_role->id ?? auth()->user()->role_id,
            'exchange_rate' => $exchange_rate ?? null,
            'executed_by' => auth()->id(),
            'ip_address' => ip_address(),
            'rec_mt_account_id' => $rec_mt_account_id ?? null,
            'sender_mt_account_id' => $sender_mt_account_id ?? null,
            'status' => Transaction::STATUS_PENDING,
            'extra_transaction_id' => $request->extra_transaction_id,
            'comment' => $ticket_no ? "MetaTrader Ticket No: {$ticket_no}" : ($request->trans_comment ?? null),
        ]);

        if ($transaction->wasRecentlyCreated) {
            $receipt_files = $request->file('attachment');
            if ($receipt_files) {
                $file_name = file_upload('/storage/receipts/', $receipt_files);
                TransactionAttachement::query()->create(['transaction_id' => $transaction->id, 'attachement' => $file_name]);
            }

            $request->session()->flash('success', trans('content.added_successfully'));

            return redirect()->route('manage-transactions.index');
        }

        $request->session()->flash('fail', trans('content.cant_process_your_transaction'));

        return redirect()->back();
    }

    public function getEmailTransactionType(Request $request)
    {
        $types = TransactionType::query()->pluck('name', 'id')->toArray();
        $email_sub_order = EmailTagSubType::query()->where('email_tag_id', $request->email_id)->first();

        return response()->json(['types' => $types, 'email_sub_order' => $email_sub_order]);
    }

    public function getUserPaymentGatewaysWithDetails(Request $request, $user_id)
    {
        $user = User::query()->with([
            'application.mainAppWallet',
            'application.appMtWallet',
        ])->findOrFail($user_id);

        $application_id = $user->application_id;

        $payments = [];
        $mt_accounts = [];

        $transaction_type = TransactionType::query()->where('id', $request->transaction_type)->firstOrFail();

        $transaction_type = $transaction_type->name;

        $is_wallet_transaction = in_array($transaction_type, array_merge(
            Transaction::$wallet_transactions,
            Transaction::$wallet_extra_transactions
        ));

        $is_agent_transaction = in_array($transaction_type, Transaction::$agent_transactions);
        $is_mt_transactions = in_array($transaction_type, Transaction::$mt_transactions);
        $is_direct_wallet_transactions = in_array($transaction_type, Transaction::$direct_wallet_transactions);

        if ($is_direct_wallet_transactions) {
            $aff_id = $user->application->affiliate_website_id;

            $isDepositTransaction = in_array($transaction_type, [Transaction::DEPOSIT_CORRECTION, Transaction::DEPOSIT]);

            $query = PaymentGateway::query()
                ->where(function ($g) use ($aff_id) {
                    $g->whereJsonContains('websites', (string) $aff_id)->whereJsonLength('countries', '>', 0);
                });

            if (!$isDepositTransaction) {
                $query->whereNotIn('slug', PaymentGateway::$create_only_deposit);
            }

            $payments = $query->pluck('name', 'id')->toArray();
        }

        $eWallet = $user->application->mainAppWallet;
        $mtWallet = $user->application->appMtWallet;

        // no e-wallet (mt wallet or trading)
        if (empty($eWallet) || $is_mt_transactions) {
            $mt_accounts = MtAccount::query()
                ->activeAccount()
                ->whereHas('mtGroup', function ($g) use ($mtWallet) {
                    if ($mtWallet) {
                        $g->where('account_type', 'wallet');
                    } else {
                        $g->isRealAccount();
                    }
                })
                ->where('application_id', $application_id)
                ->pluck('login', 'id')
                ->toArray();
        }

        return response()->json([
            'is_wallet_transaction' => $is_wallet_transaction,
            'is_agent_transaction' => $is_agent_transaction,
            'wallet' => $eWallet ?? null,
            'mt_wallet' => $mtWallet ?? null,
            'payments' => $payments ?? null,
            'mt_rec_accounts' => $mt_accounts ?? null,
        ]);
    }

    public function getUserAccountCurrency(Request $request, $user_id)
    {
        $mt_account = $currency = $currencies = null;

        $user = User::query()->with([
            'application.mainAppWallet.currency:id,code',
            'application.appMtWallet.mtGroup.currency:id,code'
        ])->findOrFail($user_id);

        $application = $user->application;

        if ($application->mainAppWallet) { // for E-Wallet
            $currency = $application->mainAppWallet->currency ?? null;
        } elseif ($application->appMtWallet) { // for MT Wallet
            $currency = $application->appMtWallet->mtGroup->currency ?? null;
        } elseif ($request->mt_account_id) {
            $mt_account = MtAccount::query()->with([
                'mtGroup.currency:id,code'
            ])->where('id', $request->mt_account_id)->first();

            $currency = $mt_account->mtGroup->currency ?? null;
        }

        if ($currency) {
            $currencies = [$currency->id => $currency->code];
        }

        return response()->json([
            'currencies' => $currencies ?? null,
        ]);
    }

    public function getUserAccountsWithCurrency($payment_id, $user_id, Request $request)
    {
        $payment = PaymentGateway::findOrFail($payment_id);

        if ($user_id) {
            $user = User::query()->with('application.appWallet.currency')->findOrFail($user_id);
        }

        $wallet = AppWallet::query()->where('application_id', $user->application->id)->with(['currency'])->first();

        $mt_account = MtAccount::query()->activeAccount()->where('application_id', $user->application_id)->with('mtGroup.currency')->first();

        switch ($request->transaction_type) {
            case 'Withdrawal':
                $currency = $wallet?->currency ?? $mt_account?->mtGroup->currency;

                break;
            default:
                $currencies = Currency::query()->whereIn('id', json_decode($payment->currencies))->pluck('code', 'id')->toArray();

                break;
        }

        if (in_array($payment->slug, array_merge(PaymentGateway::$required_bank_gateways, PaymentGateway::$walletes))) {
            $accounts = AppPaymentBank::query()->where('payment_gateway_id', $payment_id)->where('application_id', $user->application_id)->pluck('account_number', 'id')->toArray();
        } else {
            $accounts = AppPaymentGateway::query()->where('payment_gateway_id', $payment_id)->where('application_id', $user->application_id)->pluck('account_number', 'id')->toArray();
        }

        return response()->json([
            'accounts' => $accounts ?? [],
            'currencies' => $currencies ?? null,
            'currency' => $currency ?? null,
        ]);
    }

    public function getUserAccountsWithWallet($user_id)
    {
        $user = User::findOrFail($user_id);

        $recipients = User::query()->where('id', '!=', $user_id)->whereHas('application', function ($a) use ($user) {
            $a->where('id', '!=', $user->application_id)
                ->active()
                ->userApplications($user);
        })->pluck('email', 'application_id')
            ->toArray();

        return response()->json(['recipients' => $recipients]);
    }

    public function markProcessingAsDone($id, $status)
    {
        $transaction = Transaction::query()
            ->where('id', $id)
            ->where('status', Transaction::STATUS_PROCESSING)
            ->first();

        if ($transaction) {
            $transaction->status = $status;
            $transaction->save();

            session()->flash('success', trans('content.updated_successfully'));
        } else {
            session()->flash('fail', trans('content.tx_is_not_found'));
        }

        return [
            'status' => 'success',
            'redirect_url' => route('manage-transactions.index'),
        ];
    }

    public function walletSummaryRecalculate($app_id)
    {
        $this->dispatch(new CorrectTransactionsBalanceJob($app_id));

        return redirect()->back();
    }

    public function checkIbanInformation(Request $request)
    {
        $iban = $request->get('iban');

        $data = FinancialInformationHelper::ibanInformation($iban);

        $account_data = [];
        $is_valid = false;

        if (isset($data['success']) && $data['success']) {
            $is_valid = true;
            $account_data = $data['data'];
        }

        return response()->json(['success' => true, 'valid' => $is_valid, 'data' => $account_data]);
    }

    public function checkSwiftInformation(Request $request)
    {
        $swift_code = $request->get('swift_code');

        $data = FinancialInformationHelper::swiftCodeInformation($swift_code);

        $account_data = [];
        $is_valid = false;

        if (isset($data['success']) && $data['success']) {
            $is_valid = true;
            $account_data = $data['data'];
        }

        return response()->json(['success' => true, 'valid' => $is_valid, 'data' => $account_data]);
    }

    public function getCalculatedValues(Request $request)
    {
        $req_currency = $request['formData']['req_currency'];
        $rec_currency = $request['formData']['rec_currency'];
        $exchange_rate = $request['formData']['exchange_rate'] ?? 0;
        $req_amount = $request['formData']['req_amount'] ?? 0;
        $req_amount_before_ex = $req_amount;
        $rec_amount = $request['formData']['rec_amount'] ?? 0;
        $fee = $request['formData']['fee'] ?? 0;
        $fee_percentage_field = $request['formData']['fee_percentage_field'] ?? 0;
        $changed_field = $request['formData']['changed_field'];

        $rec_amount_after_ex = null;

        $rec_currency = Currency::query()->where('id', $rec_currency)->value('code');

        if ($changed_field != 'exchange_rate' && ($changed_field == 'rec_currency' || $req_currency != $rec_currency)) {
            $exchange_data = ExchangeRateHelper::getExchangeRate([
                'from_currency' => $req_currency,
                'to_currency' => $rec_currency,
                'transfer_amount' => $req_amount,
            ]);

            if ($exchange_data['status'] == 'success') {
                $rec_amount_after_ex = $exchange_data['data']['net_amount'];
                $exchange_rate = $exchange_data['data']['exchange_rate'] ?? 1;
            }
        }

        // check if the change on the rec_amount
        if ($changed_field == 'rec_amount') {
            $fee = $req_amount - $rec_amount;
            $fee_percentage_field = ($fee / $req_amount) * 100;
        } elseif ($changed_field == 'fee_percentage') {
            // check if the change on the fee_percentage
            $fee = $fee_percentage_field * $req_amount_before_ex / 100;
            $rec_amount = $req_amount - ($req_amount * $fee_percentage_field / 100);
        } elseif ($changed_field == 'fee') {
            // change on fee
            $req_amount = $rec_amount_after_ex ?? $req_amount;
            $rec_amount = $req_amount - $fee;
            $fee_percentage_field = ($fee / $req_amount_before_ex) * 100;
        } else {
            // change on exchange_rate
            $req_amount = $rec_amount_after_ex ?? $req_amount;
            $rec_amount = $req_amount - ($req_amount * $fee_percentage_field / 100);

            if (!$rec_amount_after_ex) {
                $rec_amount *= $exchange_rate;
            }

            $fee_percentage_field = ($fee / $req_amount_before_ex) * 100;
        }

        return [
            'rec_amount' => round($rec_amount, 6),
            'exchange_rate' => round($exchange_rate, 6),
            'fee' => round($fee, 6),
            'fee_percentage_field' => round($fee_percentage_field, 6),
        ];
    }
}
