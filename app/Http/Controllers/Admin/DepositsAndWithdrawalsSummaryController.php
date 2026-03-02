<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use App\Repositories\Interfaces\TransactionTypeRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;

class DepositsAndWithdrawalsSummaryController extends Controller
{
    public function index(Request $request)
    {
        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        $regulationEntities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $accountManagers = Application::getAllAccountManagerApplications()
            ->addSelect(DB::raw('CONCAT(first_name, " ", last_name , " ( " , display_name , " )") as name'))
            ->pluck('name', 'application_id')
            ->toArray();

        return view('templates.crm.admin.report_analytic.deposits-and-withdrawals-summary', [
            'regulationEntities' => $regulationEntities,
            'countries' => $countries,
            'accountManagers' => $accountManagers,
            'request' => $request,
        ]);
    }

    /**
     * @completed
     */
    public function stats(Request $request)
    {
        $transactions = $this->getTransactions($request)->get();

        $totalDeposits = $transactions->sum('total_deposits') ?? 0;
        $totalRefunds = $transactions->sum('total_refunds') ?? 0;
        $totalWithdrawals = $transactions->sum('total_withdrawals') ?? 0;

        return response()->json([
            'total_deposits' => $this->numberAbbreviate($totalDeposits),
            'total_withdrawals' => $this->numberAbbreviate($totalWithdrawals),
            'net_deposits' => $this->numberAbbreviate(($totalDeposits + $totalRefunds) - $totalWithdrawals),
        ]);
    }

    /**
     * @completed
     */
    public function netDepositPerEntityMonthly(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                DB::raw('DATE_FORMAT(transactions.created_at, "%b-%Y") as month_year'),
                'affiliate_websites.regulation_entity_id',
            )->groupBy('month_year', 'affiliate_websites.regulation_entity_id')
            ->get();

        $datasets = $this->getEntitiesDatasets($request)->map(function ($regulationEntity) use ($transactions) {
            $data = $transactions->where('regulation_entity_id', $regulationEntity['key'])
                ->map(fn ($transaction) => ($transaction->total_deposits + $transaction->total_refunds) - $transaction->total_withdrawals)
                ->values();

            return [
                'label' => $regulationEntity['label'],
                'backgroundColor' => $regulationEntity['backgroundColor'],
                'data' => $data,
            ];
        });

        return response()->json([
            'labels' => $transactions->pluck('month_year')->unique()->values(),
            'datasets' => $datasets->values(),
        ]);
    }

    /**
     * @completed
     */
    public function transactionsPerMonth(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                DB::raw('DATE_FORMAT(transactions.created_at, "%b-%Y") as month_year'),
                'transactions.transaction_type_id',
            )->groupBy('month_year', 'transactions.transaction_type_id')
            ->get();

        $datasets = $this->getTransactionsDatasets()->map(function ($dataset) use ($transactions) {
            $column = match ($dataset['key']) {
                'deposit' => 'total_deposits',
                'withdrawal' => 'total_withdrawals',
                default => $dataset['key'],
            };

            if ($dataset['key'] == 'net_deposits') {
                $data = $transactions
                    ->map(fn ($transaction) => ($transaction->total_deposits + $transaction->total_refunds) - $transaction->total_withdrawals)
                    ->values();
            } else {
                $data = $transactions->where('transaction_type_id', $dataset['id'])
                    ->map(fn ($transaction) => $transaction->{$column})
                    ->values();
            }

            return [
                'label' => $dataset['label'],
                'backgroundColor' => $dataset['backgroundColor'],
                'data' => $data,
            ];
        });

        return response()->json([
            'labels' => $transactions->pluck('month_year')->unique()->values(),
            'datasets' => $datasets,
        ]);
    }

    /**
     * @completed
     */
    public function netDepositPerEntity(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                'affiliate_websites.regulation_entity_id',
            )->groupBy('affiliate_websites.regulation_entity_id')
            ->get();

        $datasets = $this->getEntitiesDatasets($request)->map(function ($regulationEntity) use ($transactions) {
            $data = $transactions->where('regulation_entity_id', $regulationEntity['key'])
                ->map(fn ($transaction) => ($transaction->total_deposits + $transaction->total_refunds) - $transaction->total_withdrawals)
                ->sum();

            return [
                'label' => $regulationEntity['label'],
                'backgroundColor' => $regulationEntity['backgroundColor'],
                'data' => $data,
            ];
        });

        return response()->json([
            'labels' => $datasets->pluck('label'),
            'datasets' => [
                [
                    'label' => 'Net Deposits',
                    'data' => $datasets->pluck('data'),
                    'backgroundColor' => $datasets->pluck('backgroundColor'),
                ],
            ],
        ]);
    }

    /**
     * @completed
     */
    public function transactionPercentage(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                'transactions.transaction_type_id',
            )->groupBy('transactions.transaction_type_id')
            ->get();

        $datasets = $this->getTransactionsDatasets()
            ->whereNotIn('key', 'net_deposits')->map(function ($dataset) use ($transactions) {
                $column = match ($dataset['key']) {
                    'deposit' => 'total_deposits',
                    'withdrawal' => 'total_withdrawals',
                    default => $dataset['key'],
                };

                $data = $transactions
                    ->map(fn ($transaction) => $transaction->{$column})
                    ->sum();

                return [
                    'label' => $dataset['label'],
                    'backgroundColor' => $dataset['backgroundColor'],
                    'data' => $data,
                ];
            });

        return response()->json([
            'labels' => $datasets->pluck('label'),
            'datasets' => [
                [
                    'data' => $datasets->pluck('data'),
                    'backgroundColor' => $datasets->pluck('backgroundColor'),
                ],
            ],
        ]);
    }

    /**
     * @completed
     */
    public function netDepositPerMonth(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                DB::raw('DATE_FORMAT(transactions.created_at, "%b-%Y") as month_year'),
            )->groupBy('month_year')
            ->get();

        $data = $transactions
            ->map(fn ($transaction) => ($transaction->total_deposits + $transaction->total_refunds) - $transaction->total_withdrawals)
            ->values();

        return response()->json([
            'labels' => $transactions->pluck('month_year')->unique()->values(),
            'datasets' => [
                [
                    'label' => 'Net Deposits',
                    'backgroundColor' => '#4f5154',
                    'data' => $data,
                    'tension' => 0.4,
                ],
            ],
        ]);
    }

    /**
     * @completed
     */
    public function transactionsPerClient(Request $request)
    {
        $transactions = $this->getTransactions($request)
            ->addSelect(
                'users.id as user_id',
                DB::raw('CONCAT(users.first_name, " ", users.last_name, " [INGOT-", users.application_id, "]") as name'),
                DB::raw('count(transactions.id) as total_transactions'),
            )
            ->groupBy('user_id')
            ->orderByRaw('total_deposits DESC')
            ->limit(10)
            ->get();

        $datasets = $this->getTransactionsDatasets()->whereNotIn('key', ['net_deposits'])->map(function ($dataset) use ($transactions) {
            $column = match ($dataset['key']) {
                'deposit' => 'total_deposits',
                'withdrawal' => 'total_withdrawals',
                default => $dataset['key'],
            };

            $data = $transactions
                ->map(fn ($transaction) => $transaction->{$column})
                ->values();

            return [
                'label' => $dataset['label'],
                'backgroundColor' => $dataset['backgroundColor'],
                'data' => $data,
            ];
        });

        return response()->json([
            'labels' => $transactions->pluck('name')->values(),
            'datasets' => $datasets,
        ]);
    }

    public function transactionsPerAccountManager(Request $request)
    {
        $transactionTypes = $this->getTransactionTypes();

        $transactions = Transaction::query()
            ->whereHas('accountManager', function ($query) {
                $query->userApplications();
            })
            ->leftJoin('applications', 'transactions.application_id', '=', 'applications.id')
            ->leftJoin('affiliate_websites', 'applications.affiliate_website_id', '=', 'affiliate_websites.id')
            ->leftJoin('users', 'transactions.account_manager_id', '=', 'users.application_id')
            ->select(
                'users.id as manager_id',
                DB::raw('COALESCE(CONCAT(users.first_name, " ", users.last_name) , "Unknown") as manager_name'),
                DB::raw('COUNT(transactions.id) as total_transactions'),
                DB::raw('SUM(CASE WHEN transactions.transaction_type_id in ('.$transactionTypes['deposit_ids'].') THEN transactions.usd_amount ELSE 0 END) as total_deposits'),
                DB::raw('SUM(CASE WHEN transactions.transaction_type_id in ('.$transactionTypes['withdrawal_ids'].') THEN transactions.usd_amount ELSE 0 END) as total_withdrawals')
            )
            ->whereNull('transactions.deleted_at')
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereIn('transaction_type_id', $transactionTypes['all_ids'])
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('transactions.created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('transactions.created_at', '<=', $request->to_date);
            })
            ->when($request->filled('regulation_entities'), function ($query) use ($request) {
                $query->whereIn('affiliate_websites.regulation_entity_id', $request->str('regulation_entities')->explode(',')->toArray());
            })
            ->when($request->filled('users'), function ($query) use ($request) {
                $query->whereIn('transactions.user_id', $request->str('users')->explode(',')->toArray());
            })
            ->when($request->filled('managers'), function ($query) use ($request) {
                $query->whereIn('transactions.account_manager_id', $request->str('managers')->explode(',')->toArray());
            })
            ->when($request->filled('countries'), function ($query) use ($request) {
                $query->leftJoin('users as clients', 'transactions.user_id', '=', 'clients.id')->whereIn('clients.country_id', $request->str('countries')->explode(',')->toArray());
            })
            ->groupBy('manager_id')
            ->orderByRaw('total_deposits  DESC')
            ->limit(20)
            ->get();

        $datasets = $this->getTransactionsDatasets()
            ->whereNotIn('key', ['net_deposits'])->map(function ($dataset) use ($transactions) {
                $column = match ($dataset['key']) {
                    'deposit' => 'total_deposits',
                    'withdrawal' => 'total_withdrawals',
                    default => $dataset['key'],
                };

                $data = $transactions
                    ->map(fn ($transaction) => $transaction->{$column})
                    ->values();

                return [
                    'label' => $dataset['label'],
                    'backgroundColor' => $dataset['backgroundColor'],
                    'data' => $data,
                ];
            });

        return response()->json([
            'labels' => $transactions->pluck('manager_name')->values(),
            'datasets' => $datasets,
        ]);
    }

    private function getTransactions(Request $request): Builder
    {
        $transactionTypes = $this->getTransactionTypes();

        return Transaction::query()
            ->whereHas('application', function ($query) {
                $query->userApplications();
            })
            ->leftJoin('users', 'transactions.user_id', '=', 'users.id')
            ->leftJoin('applications', 'transactions.application_id', '=', 'applications.id')
            ->leftJoin('affiliate_websites', 'applications.affiliate_website_id', '=', 'affiliate_websites.id')
            ->select(
                DB::raw('SUM(CASE WHEN transactions.transaction_type_id in ('.$transactionTypes['deposit_ids'].') THEN transactions.usd_amount ELSE 0 END) as total_deposits'),
                DB::raw('SUM(CASE WHEN transactions.transaction_type_id in ('.$transactionTypes['refund_ids'].') THEN transactions.usd_amount ELSE 0 END) as total_refunds'),
                DB::raw('SUM(CASE WHEN transactions.transaction_type_id in ('.$transactionTypes['withdrawal_ids'].') THEN transactions.usd_amount ELSE 0 END) as total_withdrawals'),
            )
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereNotNull('usd_amount')
            ->whereIn('transaction_type_id', $transactionTypes['all_ids'])
            ->when($request->filled('from_date'), function ($query) use ($request) {
                $query->whereDate('transactions.created_at', '>=', $request->from_date);
            })
            ->when($request->filled('to_date'), function ($query) use ($request) {
                $query->whereDate('transactions.created_at', '<=', $request->to_date);
            })
            ->when($request->filled('regulation_entities'), function ($query) use ($request) {
                $query->whereIn('affiliate_websites.regulation_entity_id', $request->str('regulation_entities')->explode(',')->toArray());
            })
            ->when($request->filled('users'), function ($query) use ($request) {
                $query->whereIn('transactions.user_id', $request->str('users')->explode(',')->toArray());
            })
            ->when($request->filled('managers'), function ($query) use ($request) {
                $query->whereIn('transactions.account_manager_id', $request->str('managers')->explode(',')->toArray());
            })
            ->when($request->filled('countries'), function ($query) use ($request) {
                $query->whereIn('users.country_id', $request->str('countries')->explode(',')->toArray());
            });
    }

    private function getTransactionsDatasets(): Collection
    {
        $transactionTypes = resolve(TransactionTypeRepositoryInterface::class)->getByKeys(['deposit', 'withdrawal']);

        $colors = [
            'deposit' => '#56ba6f',
            'withdrawal' => '#d64550',
            'net_deposits' => '#4f5154',
        ];

        return $transactionTypes
            ->push((object) ['id' => 'net_deposits', 'key' => 'net_deposits', 'name' => 'Net Deposits'])
            ->map(fn ($transactionType) => [
                'id' => $transactionType->id,
                'key' => $transactionType->key,
                'label' => $transactionType->name,
                'backgroundColor' => $colors[$transactionType->key],
                'data' => [],
            ]);
    }

    private function getEntitiesDatasets(Request $request): Collection
    {
        $regulationEntities = resolve(RegulationEntityRepositoryInterface::class)->getAllActive();

        $colors = [
            'au' => '#ffa118',
            'global' => '#34373a',
            'jo' => ' #b30478',
            'africa' => '#28a745',
            'cyprus' => '#3d5eac',
        ];

        return $regulationEntities
            ->when(
                $request->filled('regulation_entities'),
                fn ($query) => $query->whereIn('id', $request->str('regulation_entities')->explode(',')->toArray())
            )->map(fn ($regulationEntity) => [
                'key' => $regulationEntity->id,
                'label' => $regulationEntity->name,
                'backgroundColor' => $colors[$regulationEntity->iso] ?? '#4f5154',
                'data' => [],
            ]);
    }

    private function getTransactionTypes()
    {
        $transactionTypes = TransactionType::query()
            ->whereIn('key', [
                'deposit',
                'withdrawal',
                're_fund',
            ])
            ->get(['id', 'key']);

        return [
            'deposit_ids' => $transactionTypes->whereIn('key', ['deposit'])->implode('id', ','),
            'withdrawal_ids' => $transactionTypes->whereIn('key', ['withdrawal'])->implode('id', ','),
            'refund_ids' => $transactionTypes->whereIn('key', ['re_fund'])->implode('id', ','),
            'all_ids' => $transactionTypes->pluck('id'),
        ];
    }

    private function numberAbbreviate($number)
    {
        return Number::abbreviate($number, 2) . ' $';
    }
}
