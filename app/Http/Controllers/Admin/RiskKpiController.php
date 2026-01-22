<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OrderType;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Services\KpiService;
use Illuminate\Support\Facades\DB;

class RiskKpiController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function getKpiResults($time_filter, $type)
    {
        $risk_kpi_date = request('risk_kpi_date');

        // Set configurations based on KPI type
        if ($type === 'risk') {
            $roles = Role::$hedging;
            $order_types = OrderType::$risk_kpi_orders;
            $transaction_types = TransactionType::$risk_kpi_transactions;
            $view_path = 'templates.crm.admin.dashboard.partials.risk_'.$time_filter.'_kpi_index';
            $column_names = [...$order_types, ...$transaction_types];
        } elseif ($type === 'product') {
            $roles = Role::$partnership;
            $order_types = ['request_new_instrument', 'swap_free'];
            $transaction_types = []; // No specific transaction types for product KPI
            $view_path = 'templates.crm.admin.dashboard.partials.risk_'.$time_filter.'_kpi_index_product';
            $column_names = ['add_new_instrument', 'swap_free'];
        } else {
            return response()->json(['error' => 'Invalid KPI type'], 400);
        }

        // Fetch users with the appropriate roles
        $users = Application::query()->userApplications()->active()
            ->whereHas('user.role', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            })
            ->select('users.id as user_id', DB::raw('CONCAT(first_name," ",last_name) as name'))
            ->join('users', 'applications.id', '=', 'users.application_id')
            ->pluck('name', 'user_id')
            ->toArray();

        $order_data = [];
        foreach ($order_types as $order_type) {
            $order_data[$order_type.'_result'] = KpiService::getGenericKpi(
                model: 'order',
                typeKey: $order_type,
                selectedDate: $risk_kpi_date,
                timeFilter: $time_filter,
                roles: $roles,
            );
        }

        $transaction_data = [];
        foreach ($transaction_types as $transaction_type) {
            $transaction_data[$transaction_type.'_result'] = KpiService::getGenericKpi(
                model: 'transaction',
                typeKey: $transaction_type,
                selectedDate: $risk_kpi_date,
                timeFilter: $time_filter,
                typeRelation: 'transactionType',
                logRelation: 'transactionLogs',
                roles: $roles,
            );
        }

        $data = [];
        foreach ($users as $id => $name) {
            $data[$id]['name'] = $name;
            foreach ($order_types as $order_type) {
                $data[$id][$order_type] = $order_data[$order_type.'_result'][$id] ?? null;
            }
            foreach ($transaction_types as $transaction_type) {
                $data[$id][$transaction_type] = $transaction_data[$transaction_type.'_result'][$id] ?? null;
            }
        }

        // Compose view
        $view = view($view_path, compact('data', 'order_types', 'transaction_types', 'column_names'))->render();

        // Set note
        $note_key = "content.risk_{$time_filter}_kpi_note";
        $note = trans($note_key);

        return response()->json([
            'view' => $view,
            'note' => $note,
        ]);
    }

    public function getDailyRiskKpi()
    {
        return $this->getKpiResults('daily', 'risk');
    }

    public function getWeeklyRiskKpi()
    {
        return $this->getKpiResults('weekly', 'risk');
    }

    public function getMonthlyRiskKpi()
    {
        return $this->getKpiResults('monthly', 'risk');
    }

    public function getDailyProductKpi()
    {
        return $this->getKpiResults('daily', 'product');
    }

    public function getWeeklyProductKpi()
    {
        return $this->getKpiResults('weekly', 'product');
    }

    public function getMonthlyProductKpi()
    {
        return $this->getKpiResults('monthly', 'product');
    }
}
