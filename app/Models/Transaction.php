<?php

namespace App\Models;

use App\Models\Scopes\TransactionScopes;
use Exception;
use Carbon\Carbon;
use App\Traits\IngotTrait;
use Carbon\CarbonInterval;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use App\Enums\TransactionEnum;
use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use Illuminate\Support\Facades\DB;
use App\Helpers\ExchangeRateHelper;
use App\Models\MTSync\Real\MT5Deal;
use App\Interfaces\CommentInterface;
use App\Models\MTSync\Real\MT4Trade;
use App\Traits\CustomPermissionTrait;
use Illuminate\Database\Eloquent\Model;
use App\Models\MTSync\Real\MTRealAccount;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Repositories\Interfaces\CurrencyRepositoryInterface;

class Transaction extends Model implements CommentInterface
{
    use SoftDeletes;
    use TransactionScopes;
    use IngotTrait;
    use CustomPermissionTrait;
    use TimezoneAware;
    use ActivityLog;

    public static $negative_tx_types = [
        self::EXCHANGER_WITHDRAWAL_TO_CLIENT,
        self::CLIENT_WITHDRAWAL_TO_EXCHANGER,
        self::WITHDRAW,
        self::MT_DEPOSIT_FROM_WALLET,
        self::WITHDRAW_FROM_WALLET,
        self::WITHDRAW_TO_WALLET,
        self::DEDUCTION,
        self::WHITELABEL_WITHDRAW,
        self::WITHDRAWAL_CORRECTION,
        self::HELD,
    ];

    public static $excepted_account_transactions = [
        self::INTERNAL_TRANSFER,
    ];

    public static $wallet_transactions = [
        self::EXCHANGER_WITHDRAWAL_TO_CLIENT,
        self::CLIENT_WITHDRAWAL_TO_EXCHANGER,
        self::EXCHANGER_DEPOSIT_TO_CLIENT,
        self::CLIENT_DEPOSIT_TO_EXCHANGER,
        self::MT_DEPOSIT_FROM_WALLET,
        self::MT_WITHDRAW_TO_WALLET,
        self::DEPOSIT_TO_WALLET,
        self::WITHDRAW_FROM_WALLET,
        self::DEPOSIT_FROM_WALLET,
        self::WITHDRAW_TO_WALLET,
        self::HELD,
        self::UNHELD,
    ];

    public static $wallet_extra_transactions = [
        self::BONUS,
        self::COMMISSION,
    ];

    public static $agent_transactions = [
        # agent wallet to another client wallet // agent
        self::DEPOSIT_FROM_WALLET,
        # agent wallet to another client wallet // client
        self::WITHDRAW_TO_WALLET,
    ];

    public static $exchanger_transactions = [
        self::EXCHANGER_WITHDRAWAL_TO_CLIENT,
        self::CLIENT_WITHDRAWAL_TO_EXCHANGER,
        self::EXCHANGER_DEPOSIT_TO_CLIENT,
        self::CLIENT_DEPOSIT_TO_EXCHANGER,
    ];

    public static $internal_wallet_transactions = [
        self::MT_DEPOSIT_FROM_WALLET,
        self::MT_WITHDRAW_TO_WALLET,
        self::DEPOSIT_TO_WALLET,
        self::WITHDRAW_FROM_WALLET,
        self::DEPOSIT_FROM_WALLET,
        self::WITHDRAW_TO_WALLET,
    ];

    public static $direct_wallet_transactions = [
        self::DEPOSIT,
        self::WITHDRAW,
        self::DEPOSIT_CORRECTION,
        self::WITHDRAWAL_CORRECTION,
        self::REFUND,
        self::HELD,
        self::UNHELD,
    ];

    public static $mt_transactions = [
        self::MT_DEPOSIT_FROM_WALLET,
        self::MT_WITHDRAW_TO_WALLET,
        self::WITHDRAW_FROM_WALLET,
        self::DEPOSIT_TO_WALLET,
    ];

    public static $following_roles = [
        'admin',
        'ceo',
        'cco',
        'jr-customer-service',
        'sr-customer-service',
        'mg-customer-service',
        'moderator',
        'mg-accounting',
        'sr-accounting',
        'sr-accounting-jo',
        'sales-manager',
        'sales',
        'telesales',
        'persian-acquisition',
        'persian-retention',
        'acquisition-telesales',
        'jr-retention-telesales',
        'sr-retention-telesales',
        'mg-retention',
        'telesales-manager',
        'mg-acquisition',
        'sr-payment-analyst',
        'mg-payment-analyst',
        'global-expansion',
        'market-strategy',
        'mg-dealing',
        'compliance',
        'mg-internal-audit',
        'internal-audit',
        'mg-risk-management',
    ];

    public static $execution_roles = [
        'admin',
        'mg-accounting',
        'sr-payment-analyst',
        'mg-payment-analyst',
    ];

    public static $exchange_roles = [
        'jr-customer-service' => ['sr-customer-service'],
    ];

    public static $cross_entities_roles = [
        'jr-payment-analyst',
        'sr-payment-analyst',
    ];

    public static $allowed_related_roles = [
        'hedging',
        'sr-bo-admin',
        'jr-bo-admin',
    ];

    public static $statuses = [
        '0' => 'pending',
        '1' => 'approved',
        '2' => 'processing',
        '-1' => 'rejected',
        '-2' => 'canceled',
        '-3' => 'suspended',
    ];

    public const STATUS_SUSPENDED = '-3';

    public const STATUS_CANCELED = '-2';

    public const STATUS_REJECTED = '-1';

    public const STATUS_PENDING = '0';

    public const STATUS_APPROVED = '1';

    public const STATUS_PROCESSING = '2';

    public const DEPOSIT = 'Deposit';

    public const WITHDRAW = 'Withdrawal';

    public const EXCHANGER_WITHDRAWAL_TO_CLIENT = 'Exchanger withdrawal to client';

    public const EXCHANGER_DEPOSIT_TO_CLIENT = 'Exchanger deposit to client';

    public const CLIENT_DEPOSIT_TO_EXCHANGER = 'Client deposit to exchanger';

    public const CLIENT_WITHDRAWAL_TO_EXCHANGER = 'Client withdrawal to exchanger';

    public const CELLXPERT_DEPOSIT = 'Cellxpert Deposit';

    public const DEPOSIT_FROM_WALLET = 'Client Deposit from Wallet';

    public const WITHDRAW_TO_WALLET = 'Client Withdraw to Wallet';

    public const MT_DEPOSIT_FROM_WALLET = 'MT Deposit from Wallet';

    public const MT_WITHDRAW_TO_WALLET = 'MT Withdraw to Wallet';

    public const INTERNAL_TRANSFER = 'Internal Transfer';

    public const DEDUCTION = 'Deduction';

    public const E_WALLET = 'E-Wallet';

    public const BONUS = 'Bonus';

    public const REFUND = 'Re Fund';

    public const MT_REFUND = 'Refund to MetaTrader';

    public const HELD = 'Held Amount';

    public const UNHELD = 'Release Hold Amount';

    public const DEPOSIT_TO_WALLET = 'Transfer from MT to Wallet';

    public const WITHDRAW_FROM_WALLET = 'Transfer from Wallet to MT';

    public const WHITELABEL_DEPOSIT = 'Whitelabel Deposit';

    public const WHITELABEL_WITHDRAW = 'Whitelabel Withdrawal';

    public const WHITELABEL_INTERNAL_TRANSFER = 'Whitelabel Internal Transfer';

    public const CREDIT = 'Request Credit';

    public const COMMISSION = 'Commission';

    public const DEPOSIT_CORRECTION = 'Deposit Correction';

    public const WITHDRAWAL_CORRECTION = 'Withdrawal Correction';

    public const TIME_LOCK_COMMENT = 'Please wait 15 seconds before attempting to execute again!';

    protected $guarded = ['id'];

    protected $casts = [
        'req_amount' => 'float',
        'rec_amount' => 'float',
        'exchange_rate' => 'float',
        'source' => 'integer',
        'extra_details' => 'array',
        'executed_at' => 'datetime',
    ];

    protected $perPage = 50;

    protected static function booted(): void
    {
        static::addGlobalScope('isNotSuspended', function ($query) {
            $query->when(in_array(auth()->user()?->role?->name, Role::$client_roles), function ($query) {
                $query->whereNot('status', self::STATUS_SUSPENDED);
            });
        });

        static::deleting(function ($transaction) {
            $transaction->transactionAttachements()->delete();
            $transaction->transactionLogs()->delete();
            $transaction->comments()->delete();
            $transaction->hidden()->delete();
            $transaction->temporaryFund()->delete();
            $transaction->originalTransaction()->delete();
        });
    }

    public static function getTotalTransactions($app_ids = [], $from_date = null, $to_date = null)
    {
        $result = [];

        $deposit = TransactionType::query()->whereIn('key', ['deposit', 'deposit_correction'])->pluck('id')->toArray();

        $withdraw = TransactionType::query()->whereIn('key', ['withdrawal', 'withdrawal_correction'])->pluck('id')->toArray();

        $payment_gateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $deposits = implode(',', (array) $deposit);
        $withdraws = implode(',', (array) $withdraw);

        if ($app_ids) {
            $transactions = Transaction::select(
                DB::raw('application_id'),
                DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits)   and status = '1' THEN usd_amount ELSE 0 END) AS total_deposits"),
                DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws)  and status = '1' THEN usd_amount ELSE 0 END) AS total_withdrawals"),
                DB::raw("SUM(CASE WHEN transaction_type_id in ($deposits)   and status = '1' THEN 1 ELSE 0 END) AS num_deposits"),
                DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws)  and status = '1' THEN 1 ELSE 0 END) AS num_withdrawals"),
                DB::raw("SUM(CASE WHEN transaction_type_id in ($withdraws)  and status = '0' THEN req_amount ELSE 0 END) AS total_pending_withdrawals"),
                DB::raw('GROUP_CONCAT(DISTINCT source) AS payment_method_ids'),
                DB::raw('MIN(created_at) AS first_deposit_date'),
                DB::raw('MAX(created_at) AS last_deposit_date'),
            )
                ->whereIntegerInRaw('application_id', $app_ids);

            if ($from_date) {
                $transactions->whereDate('created_at', '>=', $from_date);
            }

            if ($to_date) {
                $transactions->whereDate('created_at', '<=', $to_date);
            }

            $transactions = $transactions->groupBy('application_id')->get()->toArray();

            foreach ($transactions as $app_trans) {
                $payment_method_names = null;
                $payment_method_ids = explode(',', $app_trans['payment_method_ids']) ?? [];
                if ($payment_method_ids) {
                    $payment_method_names = array_intersect_key($payment_gateways, array_flip($payment_method_ids));
                    $payment_method_names = implode(', ', (array) $payment_method_names);
                }

                $result[$app_trans['application_id']] = [
                    'total_deposits' => $app_trans['total_deposits'],
                    'first_deposit_date' => $app_trans['first_deposit_date'],
                    'last_deposit_date' => $app_trans['last_deposit_date'],
                    'total_withdrawals' => $app_trans['total_withdrawals'],
                    'num_deposits' => $app_trans['num_deposits'],
                    'num_withdrawals' => $app_trans['num_withdrawals'],
                    'total_pending_withdrawals' => $app_trans['total_pending_withdrawals'],
                    'payment_methods' => $payment_method_names,
                ];
            }
        }

        return $result;
    }

    public static function getMtTransfers($app_ids = [])
    {
        $transactions = new Collection();

        if (!is_array($app_ids)) {
            $app_ids = (array) $app_ids;
        }

        $userMtLogins = MtAccount::query()
        ->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', MtGroup::TRANSACTIONAL_ACCOUNT_TYPES);
        })->whereIntegerInRaw('application_id', $app_ids)->pluck('login')->toArray();

        $trades = MT4Trade::query()->where('action', '6')
            ->whereIn('login', $userMtLogins)
            ->when(request()->has('transaction_from'), function ($q) {
                $q->whereDate('open_time', '>=', request()->transaction_from);
            })
            ->when(request()->has('transaction_to'), function ($q) {
                $q->whereDate('open_time', '<=', request()->transaction_to);
            })
            ->where(function ($q) {
                $notLikeArray = ['agent', 'rebate', 'adjustment', 'adjusment', 'paid', 'salary', 'cea', 'cash', 'fee'];
                foreach ($notLikeArray as $key => $item) {
                    $q->where('comment', 'NOT LIKE', '%' . $item . '%');
                }
            })
            ->select([
                'login','account_id','ticket','profit','open_time','comment'
            ])->get();

        $deals = MT5Deal::query()->where('action', '2')
            ->whereIn('login', $userMtLogins)
            ->when(request()->has('transaction_from'), function ($q) {
                $q->whereDate('time', '>=', request()->transaction_from);
            })
            ->when(request()->has('transaction_to'), function ($q) {
                $q->whereDate('time', '<=', request()->transaction_to);
            })
            ->where(function ($q) {
                $notLikeArray = ['agent', 'rebate', 'adjustment', 'adjusment', 'paid', 'salary', 'cea', 'cash', 'fee'];
                foreach ($notLikeArray as $key => $item) {
                    $q->where('comment', 'NOT LIKE', '%' . $item . '%');
                }
            })->select([
                'login', 'account_id', 'deal', 'profit', 'time as open_time', 'comment'
            ])->get();

        $transactions = $trades->merge($deals);

        return $transactions->sortByDesc('open_time');
    }

    public static function getTotalDeposits($app_ids, $year, $month): array
    {
        return DB::table('transactions')
            ->select('closer_app_id', DB::raw('SUM(usd_amount) as deposits'))
            ->whereIn(DB::raw('MONTH(transactions.created_at)'), (array) $month)
            ->whereYear('transactions.created_at', '=', $year)
            ->join('transaction_types', function ($join) {
                $join->on('transaction_types.id', '=', 'transactions.transaction_type_id')
                    ->whereIn('transaction_types.key', ['deposit', 'deposit_correction'])
                    ->whereNull('transaction_types.deleted_at');
            })
            ->leftJoin('applications', 'applications.id', '=', 'transactions.application_id')
            ->leftJoin('app_relations', function ($join) use ($app_ids) {
                $join->on('app_relations.child_app_id', '=', 'applications.id')
                    ->whereIntegerInRaw('closer_app_id', $app_ids);
            })
            ->whereNotNull('closer_app_id')
            ->whereNull('transactions.deleted_at')
            ->whereNull('applications.deleted_at')
            ->groupBy('app_relations.closer_app_id')
            ->get()
            ->keyBy('closer_app_id')
            ->toArray();
    }

    public static function retentionTransaction($retentions, $transactions_keys, $date)
    {
        $carbonDate = Carbon::parse($date);
        $month = $carbonDate->format('m');
        $year = $carbonDate->format('Y');

        return DB::table('transactions')
            ->selectRaw('CONCAT(users.first_name , " " , users.last_name) as name, SUM(transactions.usd_amount) as total_deposits')
            ->whereYear('transactions.created_at', '=', $year)
            ->whereMonth('transactions.created_at', '=', $month)
            ->join('transaction_types', function ($join) use ($transactions_keys) {
                $join->on('transaction_types.id', '=', 'transactions.transaction_type_id')
                    ->whereIn('transaction_types.key', $transactions_keys)
                    ->whereNull('transaction_types.deleted_at');
            })
            ->leftJoin('applications', 'applications.id', '=', 'transactions.application_id')
            ->leftJoin('app_relations', function ($join) use ($retentions) {
                $join->on('app_relations.child_app_id', '=', 'applications.id')
                    ->whereIntegerInRaw('follower_app_id', $retentions);
            })
            ->join('users', 'app_relations.follower_app_id', '=', 'users.application_id')
            ->whereNotNull('follower_app_id')
            ->whereNull('transactions.deleted_at')
            ->whereNull('applications.deleted_at')
            ->groupBy('follower_app_id', 'users.first_name', 'users.last_name')
            ->get()->groupBy('name')->map(function ($items) {
                return $items->sum('total_deposits');
            })->toArray();
    }

    public static function firstDepositsCount($app_ids, $year, $month)
    {
        return Application::query()
            ->whereIntegerInRaw('id', $app_ids)
            ->with(['oldestApprovedDeposit'])
            ->whereHas('oldestApprovedDeposit', function ($transaction) use ($month, $year) {
                $transaction->whereIn(DB::raw('MONTH(transactions.created_at)'), (array) $month)
                    ->whereYear('transactions.created_at', '=', $year);
            })->count();
    }

    public static function getFirstDeposits($app_ids, $year, $month)
    {
        return Application::query()
            ->whereIntegerInRaw('id', $app_ids)
            ->with(['oldestApprovedDeposit'])
            ->whereHas('oldestApprovedDeposit', function ($transaction) use ($month, $year) {
                $transaction->whereIn(DB::raw('MONTH(transactions.created_at)'), (array) $month)
                    ->whereYear('transactions.created_at', '=', $year);
            })->get()
            ->sum('oldestApprovedDeposit.usd_amount');
    }

    # Get sum of Re-deposits (next deposit after the first one)
    public static function getReDeposits($app_ids, $year, $month)
    {
        $sum_deposits = 0;

        $applications = Application::query()
            ->whereIntegerInRaw('id', $app_ids)
            ->with(['approvedDeposits' => function ($query) {
                $query->orderBy('created_at');
            }])
            ->get();

        foreach ($applications as $application) {
            // Get 2nd deposit if it exists
            $secondDeposit = $application->approvedDeposits->skip(1)->first();

            if ($secondDeposit && $secondDeposit->created_at->year == $year && in_array($secondDeposit->created_at->month, (array) $month)) {
                $sum_deposits += $secondDeposit->usd_amount ?? 0;
            }
        }

        return $sum_deposits;
    }

    public static function getSenderAndReceiverData($transaction)
    {
        $live_accounts = MtAccount::query()
            ->whereIn('id', [$transaction->sender_mt_account_id, $transaction->rec_mt_account_id])
            ->with([
                'mtGroup.tradingPlatform' => function ($q) {
                    $q->select('id', 'name');
                },
            ])
            ->get(['id', 'login', 'mt_group_id']);

        foreach ($live_accounts as $mt_account) {
            try {
                if ($mt_account->mtGroup->tradingPlatform->name == 'mt5') {
                    $mt5 = new MetaTrader5();

                    $info = $mt5->getAccountInformation($mt_account->login, $mt_account->mtGroup);
                    $result = json_decode((string) $info, true);
                    if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                        $mt_account->setAttribute('balance', number_format($result['data']['Balance'], 2) ?? 0);
                        $mt_account->setAttribute('equity', number_format($result['data']['Equity'], 2) ?? 0);
                        $mt_account->setAttribute('free_margin', number_format($result['data']['MarginFree'], 2) ?? 0);
                        $mt_account->setAttribute('credit', number_format($result['data']['Credit'], 2) ?? 0);
                    }
                } else {
                    $mt4 = new MetaTrader4();
                    $info = $mt4->getAccountInformation($mt_account->login, $mt_account->mtGroup);
                    $result = json_decode($info, true);
                    if ($result && array_key_exists('status', $result) && $result['status'] == 'success') {
                        $mt_account->setAttribute('balance', number_format($result['data']['balance'], 2));
                        $mt_account->setAttribute('equity', number_format($result['data']['equity'], 2));
                        $mt_account->setAttribute('free_margin', number_format($result['data']['freemargin'], 2) ?? 0);
                        $mt_account->setAttribute('credit', number_format($result['data']['credit'], 2) ?? 0);
                    }
                }
            } catch (Exception $e) {
            }
        }

        return [
            'sender_data' => $live_accounts?->where('id', $transaction->sender_mt_account_id)->first(),
            'receiver_data' => $live_accounts?->where('id', $transaction->rec_mt_account_id)->first(),
        ];
    }

    /**
     * Model relations
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'model');
    }

    public function flagType()
    {
        return $this->morphMany(FlagType::class, 'model')->hasAccess();
    }

    public function lastFlagType()
    {
        return $this->morphOne(FlagType::class, 'model')->hasAccess()->latest();
    }

    public function getCommentAccountableManager()
    {
        $accountableManager = null;

        $this->loadMissing([
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.closerApplication.mainUser',
        ]);

        $appRelation = $this->application->appRelation;
        if ($appRelation) {
            if ($appRelation->followerApplication) {
                $accountableManager = $appRelation->followerApplication?->mainUser;
            } elseif ($appRelation->closerApplication) {
                $accountableManager = $appRelation->closerApplication?->mainUser;
            }
        }

        return $accountableManager;
    }

    public function getCommentUser()
    {
        return $this->user;
    }

    public function executedBy()
    {
        return $this->belongsTo(User::class, 'executed_by');
    }

    public function proceedBy()
    {
        return $this->belongsTo(User::class, 'proceed_by');
    }

    public function walletCurrencyAfterTransaction()
    {
        return $this->belongsTo(Currency::class, 'wallet_currency_after_transaction');
    }

    public function appWallet()
    {
        return $this->belongsTo(AppWallet::class);
    }

    public function transactionAttachements()
    {
        return $this->hasMany(TransactionAttachement::class);
    }

    public function temporaryFund()
    {
        return $this->hasMany(TemporaryFund::class);
    }

    public function transactionLogs()
    {
        return $this->hasMany(TransactionLog::class);
    }

    public function oldestTransactionLog()
    {
        return $this->hasOne(TransactionLog::class)->oldestOfMany();
    }

    public function latestTransactionLog(): HasOne
    {
        return $this->hasOne(TransactionLog::class)->latestOfMany();
    }

    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class, 'source');
    }

    public function reqCurrency()
    {
        return $this->belongsTo(Currency::class, 'req_currency');
    }

    public function recCurrency()
    {
        return $this->belongsTo(Currency::class, 'rec_currency');
    }

    public function walletCurrency()
    {
        return $this->belongsTo(Currency::class, 'wallet_currency_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function accountManager(): BelongsTo
    {
        return $this->belongsTo(Application::class, 'account_manager_id');
    }

    public function senderMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'sender_mt_account_id');
    }

    public function recMtAccount()
    {
        return $this->belongsTo(MtAccount::class, 'rec_mt_account_id');
    }

    public function trashedSenderMtAccount()
    {
        return $this->senderMtAccount()->withTrashed();
    }

    public function trashedRecMtAccount()
    {
        return $this->recMtAccount()->withTrashed();
    }

    public function appPaymentBank()
    {
        return $this->belongsTo(AppPaymentBank::class, 'app_payment_id');
    }

    public function appPaymentGateway()
    {
        return $this->belongsTo(AppPaymentGateway::class, 'app_payment_id');
    }

    public function originalTransaction()
    {
        return $this->hasOne(OriginalTransaction::class);
    }

    public function appPayment()
    {
        if (in_array($this->paymentGateway?->slug, PaymentGateway::$required_bank_gateways)) {
            return $this->appPaymentBank()?->withTrashed();
        } else {
            return $this->appPaymentGateway()?->withTrashed();
        }
    }

    public function viewers()
    {
        return $this->morphMany(PageView::class, 'viewable');
    }

    public function lastViewer()
    {
        return $this->morphOne(PageView::class, 'viewable')->latestOfMany();
    }

    public function transactionType()
    {
        return $this->belongsTo(TransactionType::class);
    }

    public function siteBank()
    {
        return $this->belongsTo(SiteBankingDetail::class, 'site_bank_id');
    }

    public function hidden()
    {
        return $this->hasOne(HiddenTransaction::class);
    }

    public function riskTimeFrame()
    {
        $logs = $this->transactionLogs()->orderBy('created_at');

        $workflow = TransactionEnum::getWorkflow();

        // if transaction assigns to risk
        $assign_to_risk = in_array($workflow[$this->application->affiliate_website_id][$this->transactionType->name]['assign_to_role'], Role::$risk_roles);

        if ($assign_to_risk) {
            $next = $logs->whereHas('role', function ($r) {
                $r->whereNotIn('name', Role::$risk_roles);
            })->where('created_at', '>', $this->created_at)->first();

            if ($next) {
                $diff = Carbon::parse($next->created_at)->diffInMilliseconds($this->created_at);

                return CarbonInterval::millisecond($diff)->cascade()->forHumans();
            }

            $diff = now()->diffInMilliseconds($this->created_at);

            return CarbonInterval::millisecond($diff)->cascade()->forHumans();
        }
    }

    public function paymentTimeFrame()
    {
        $this->loadMissing('transactionLogs.role');

        $logs = $this->transactionLogs->sortBy('created_at');

        // get logs since it assigned to payment department
        $start = $logs->whereIn('role.name', Role::$payment_analysis_roles)->first();

        if ($start) {
            // when payment change the status
            $last_update = $logs
                ->where('id', '!=', $start->id)
                ->where('status', '!=', self::STATUS_PENDING)
                ->first();

            // calculate until payment took an action
            if ($last_update && $start) {
                return CarbonInterval::millisecond(Carbon::parse($last_update->created_at)->diffInMilliseconds($start->created_at))->cascade()->forHumans();
            } elseif ($start) {
                return CarbonInterval::millisecond(now()->diffInMilliseconds($start->created_at))->cascade()->forHumans();
            }
        }
    }

    public function kpiPayment($paymentRoles)
    {
        $logs = $this->transactionLogs->sortBy('created_at');

        $roles_sum = [];
        foreach ($logs as $key => $log) {
            if ($key > 0) {
                $sum = Carbon::parse($log->created_at)->diffInSeconds($logs[$key - 1]->created_at);
                $last_role = $paymentRoles[$logs[$key - 1]->role_id] ?? null;
                if ($last_role) {
                    if (isset($roles_sum[$last_role])) {
                        $roles_sum[$last_role] += $sum;
                    } else {
                        $roles_sum[$last_role] = $sum;
                    }
                }
            }
        }

        foreach ($roles_sum as $key => $role_sum) {
            $roles_sum[$key] = CarbonInterval::seconds($role_sum)->cascade()->format('%hh %im %ss');
        }

        return $roles_sum;
    }

    public function transactionInternalSystem()
    {
        return $this->hasOne(TransactionInternalSystem::class);
    }

    public function getExecutionTime()
    {
        return Carbon::parse($this->created_at)->diff($this->executed_at)->format('%ad %hh %im %ss');
    }

    public function getAccountingExecutionTime(): string
    {
        if ($this->created_at == $this->updated_at || $this->status == self::STATUS_PENDING) {
            return '-';
        }

        $accounting_times = 0;
        $transaction_logs = $this->transactionLogs->sortBy('created_at');

        foreach ($transaction_logs as $log) {
            $next = $transaction_logs->where('created_at', '>', $log->created_at)->first();
            if ($next) {
                $diff = strtotime($next->created_at) - strtotime($log->created_at);
                if (in_array($log->role->name, Role::$accounting_roles)) {
                    $accounting_times += $diff;
                }
            }
        }
        if ($accounting_times) {
            return CarbonInterval::seconds($accounting_times)->cascade()->forHumans(true);
        }

        return '-';
    }

    public function getTransactionAmount()
    {
        $this->loadAggregate(['recCurrency', 'reqCurrency'], 'code');

        if ($this->rec_amount && $this->rec_currency) {
            return $this->rec_amount . ' ' . $this->rec_currency_code;
        } else {
            return $this->req_amount . ' ' . $this->req_currency_code;
        }
    }

    public function balanceAfterTransaction()
    {
        $balance = $currency = null;

        # balance of app wallet
        $this->loadMissing([
            'application.mainAppWallet',
            'application.appMtWallet',
        ]);

        if ($this->application->mainAppWallet) {
            $e_wallet = DB::table('app_wallets')
                ->select('balance', 'currency_id')
                ->where('application_id', $this->application_id)
                ->whereNull('deleted_at')
                ->first();

            $balance = $e_wallet->balance ?? null;
            $currency = $e_wallet->currency_id ?? null;
        } elseif ($this->application->appMtWallet) {
            # balance of mt account
            $mt_wallet = $this->application->appMtWallet;
            $mt_account_info = MtAccount::getMtAvailableEquityWithCurrency($mt_wallet->id);
            $balance = $mt_account_info['balance'] ?? null;
            $currency = Currency::query()->where('id', $mt_account_info['currency'])->value('id') ?? null;
        }

        return [
            'balance' => $balance,
            'currency' => $currency,
        ];
    }

    public function whitelabelTransaction(): HasOne
    {
        return $this->hasOne(WhitelabelTransaction::class);
    }

    public function isWhitelabel(): bool
    {
        return $this->extra_details
            && isset($this->extra_details['is_whitelabel'])
            && $this->extra_details['is_whitelabel'] == true ?? false;
    }

    public function isFirstDeposit()
    {
        $first_deposit_id = Transaction::query()
            ->where('application_id', $this->application_id)
            ->whereHas('transactionType', function ($t) {
                $t->keys(['deposit', 'deposit_correction']);
            })
            ->oldest()
            ->value('id');

        return $first_deposit_id == $this->id;
    }

    public function getUsdAmount(): null | float
    {
        $currencies = resolve(CurrencyRepositoryInterface::class)->getAll();

        $req_currency_code = $currencies->firstWhere('id', $this->req_currency)?->code ?? null;
        $rec_currency_code = $currencies->firstWhere('id', $this->rec_currency)?->code ?? null;

        if ($rec_currency_code == 'USD') {
            return $this->rec_amount;
        }

        $usd_amount = null;

        $amount = $this->rec_amount ?? $this->req_amount;
        $currency = $rec_currency_code ?? $req_currency_code;

        if ($amount && $currency) {
            $exchange_details = ExchangeRateHelper::getExchangeRate([
                'transfer_amount' => $amount,
                'from_currency' => $currency,
                'to_currency' => 'USD',
            ]);

            if (array_key_exists('data', $exchange_details)) {
                $usd_amount = $exchange_details['data']['net_amount'];
            }
        }

        return $usd_amount;
    }

    public function getDisplayAmount()
    {
        if (!$this->relationLoaded('transactionType')) {
            $this->loadAggregate('transactionType', 'name');
        }

        if (in_array($this->transaction_type_name, self::$negative_tx_types)) {
            return $this->req_amount;
        } else {
            return $this->rec_amount;
        }
    }

    public function getDisplayCurrency()
    {
        if (!$this->relationLoaded('transactionType')) {
            $this->loadAggregate('transactionType', 'name');
        }

        if (in_array($this->transaction_type_name, self::$negative_tx_types)) {
            if (!$this->relationLoaded('reqCurrency')) {
                $this->loadAggregate('reqCurrency', 'code');
            }

            return $this->req_currency_code;
        } else {
            if (!$this->relationLoaded('recCurrency')) {
                $this->loadAggregate('recCurrency', 'code');
            }

            return $this->rec_currency_code;
        }
    }

    public function created_by()
    {
        $executed_by = $this->transactionLogs()->first()?->executedBy;

        return $executed_by?->full_name . '(' . $executed_by?->role->display_name . ')';
    }

    public static function totalDeposits($application_id)
    {
        $total_deposits = Transaction::query()
            ->where('application_id', $application_id)
            ->whereHas('transactionType', function ($t) {
                $t->where('key', strtolower(Transaction::DEPOSIT));
            })
            ->sum('rec_amount');

        return $total_deposits;
    }

    public static function clientLastTransactions($application_id, $duration, $transaction_type)
    {
        $withdrawals = Transaction::query()
            ->where('application_id', $application_id)
            ->whereHas('transactionType', function ($t) use ($transaction_type) {
                $t->whereIn('key', (array) $transaction_type);
            })
            ->where('created_at', '>=', now()->subDays($duration))
            ->where('status', Transaction::STATUS_APPROVED)
            ->get();

        return $withdrawals;
    }

    public static function checkAutomaticWithdrawal($amount, $user, $transactionType)
    {
        if ($amount > 25000) {
            return false;
        }

        // client's third withdrawal within the last 24 hours
        $userWithdrawTransactions = Transaction::clientLastTransactions($user->application_id, 1, $transactionType);
        if ($userWithdrawTransactions->count() >= 3) {
            return false;
        }

        // The client's seventh withdrawal within the last 7 working days
        $userWithdrawTransactions = Transaction::clientLastTransactions($user->application_id, 7, $transactionType);

        if ($userWithdrawTransactions->count() >= 7) {
            return false;
        }

        // If the client profit 20% from the total portal deposits
        $totalProfit = MTRealAccount::accountsTotalProfit($user->application_id);
        $totalDeposits = Transaction::totalDeposits($user->application_id);

        if ($totalProfit > ($totalDeposits * 0.2)) {
            return false;
        }

        // If the client profit more than 10,000 USD for all accounts
        if ($totalProfit > 10000) {
            return false;
        }

        return true;
    }

    public function getStringStatus()
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Pending',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PROCESSING => 'Under Processing',
            self::STATUS_CANCELED => 'Canceled',
            default => 'Unknown',
        };
    }

    public function getBadgeClass()
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'badge-outline-warning',
            self::STATUS_APPROVED => 'badge-outline-success',
            self::STATUS_REJECTED => 'badge-outline-danger',
            self::STATUS_PROCESSING => 'badge-outline-dark',
            self::STATUS_CANCELED => 'badge-outline-secondary',
            default => 'bg-primary',
        };
    }

    public function isSenderCashAccount(): bool
    {
        return $this->senderMtAccount->mtGroup->account_type == 'cash';
    }
}
