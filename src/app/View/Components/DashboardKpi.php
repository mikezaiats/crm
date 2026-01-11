<?php

namespace App\View\Components;

use App\Models\Application;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;
use DateTime ;

class DashboardKpi extends Component
{
    public $chartData;

    public $currentMonthFTDCount;

    public $currentMonthData;

    public $last6Months;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        if (!auth()->check() && $hash = request('hash')) {
            $appId = (int) base64_decode($hash) ;
            $app = Application::query()
                ->whereHas('mainUser.role', function ($roleQuery) {
                    $roleQuery->whereIn('name', Role::$sales_roles + Role::$telesales_roles);
                })
                ->with(['mainUser'])
                ->findOrFail($appId);
            $user = $app->mainUser;
        } else {
            $user = auth()->user();
        }

        $salesList = Application::departmentMembersList(
            role_name: Role::$sales_roles + Role::$telesales_roles,
            user: $user
        );

        $salesAppIds = array_keys($salesList);
        $data = $this->getFTDs($salesAppIds);

        $last6Months = [];
        $today = new DateTime();

        for ($i = 5; $i >= 0; $i--) {
            $last6Months[] = $today->format('F-Y');
            $today->modify('-1 month');
        }

        $this->chartData = $data['chartData'];
        $this->currentMonthFTDCount = $data['currentMonthFTDCount'];
        $this->currentMonthData = $data['currentMonthData'];
        $this->last6Months = array_reverse($last6Months);
    }

    private function getFTDs(array $salesAppIds)
    {
        $monthsAgo = 5;
        $startDate = now()->subMonths($monthsAgo)->startOfMonth();

        $salesNames = User::query()
            ->select(DB::raw('UPPER(CONCAT(SUBSTRING(users.first_name, 1, 2), SUBSTRING(users.last_name, 1, 2))) AS name'))
            ->whereIntegerInRaw('application_id', $salesAppIds)
            ->pluck('name')
            ->toArray();

        // Prepare chart data
        $chartData = [];
        $currentMonthData = [];

        foreach ($salesNames as $abbreviationName) {
            for ($m = 0; $m <= $monthsAgo; $m++) {
                $subDate = now()->subMonths($m);
                $sYear = $subDate->year;
                $sMonth = $subDate->month;

                $chartData[$abbreviationName]["$sYear$sMonth"] = [
                    'year' => $sYear,
                    'month' => $sMonth,
                    'count' => 0
                ];
            }

            $currentMonthData[$abbreviationName] = 0;
        }
        $oldestTransactions = Transaction::query()
            ->select(
                DB::raw('UPPER(CONCAT(SUBSTRING(users.first_name, 1, 2), SUBSTRING(users.last_name, 1, 2))) AS name'),
                DB::raw('account_manager_id'),
                DB::raw('YEAR(transactions.executed_at) AS Year'),
                DB::raw('MONTH(transactions.executed_at) AS Month'),
                DB::raw('COUNT(DISTINCT transactions.application_id) AS ftdCount'),
                DB::raw('GROUP_CONCAT(DISTINCT transactions.application_id) AS OldestApplicationIds')
            )
            ->join('app_relations', 'child_app_id', 'transactions.application_id')
            ->join(DB::raw('(
                SELECT
                    application_id,
                    MIN(executed_at) AS OldestDepositDate
                FROM
                    transactions
                WHERE
                    transaction_type_id in (1)
                    AND status = 1
                GROUP BY application_id) AS oldest'), function ($join) {
                $join->on('transactions.application_id', '=', 'oldest.application_id')
                    ->on('transactions.executed_at', '=', 'oldest.OldestDepositDate');
            })
            ->join('users', 'account_manager_id', 'users.application_id')
            ->whereIn('account_manager_id', $salesAppIds)
            ->where('transactions.transaction_type_id', '=', 1)
            ->where('status', '=', 1)
            ->whereDate('transactions.executed_at', '>', $startDate)
            ->groupBy('name', 'account_manager_id', DB::raw('YEAR(transactions.executed_at)'), DB::raw('MONTH(transactions.executed_at)'))
            ->get()
            ->toArray();

        foreach ($oldestTransactions as $transaction) {
            $name = $transaction['name'];
            $year = $transaction['Year'];
            $month = $transaction['Month'];
            $count = $transaction['ftdCount'];

            $chartData[$name][$year.$month] = [
                'year' => $year,
                'month' => $month,
                'count' => $count
            ];
        }

        foreach ($chartData as $key => $value) {
            $chartData[$key] = array_values($value);
        }

        $currentData = collect($oldestTransactions)
            ->where('Year', now()->year)
            ->where('Month', now()->month)
            ->groupBy('name')
            ->map(function ($item) {
                return $item[0]['ftdCount'] ?? 0;
            })
            ->toArray();

        foreach ($currentMonthData as $dName => $dCount) {
            $currentMonthData[$dName] = $currentData[$dName] ?? $dCount;
        }

        arsort($currentMonthData);

        $currentMonthFTDCount = collect($oldestTransactions)
            ->where('Year', now()->year)
            ->where('Month', now()->subMonths(1)->month)
            ->sum('ftdCount');

        return [
            'chartData' => $chartData,
            'currentMonthData' => $currentMonthData,
            'currentMonthFTDCount' => $currentMonthFTDCount,
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard-kpi');
    }
}
