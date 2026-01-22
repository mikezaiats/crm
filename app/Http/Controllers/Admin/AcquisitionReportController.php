<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\CallHistory;
use App\Models\Role;
use App\Models\SalesTarget;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AcquisitionReportController extends Controller
{
    public function index()
    {
        abort(404);
    }

    public function getAcquisitionDailyKpi(Request $request): JsonResponse
    {
        $selected_day = date('Y-m-d', (strtotime($request->day)));

        $acquisitions = Application::query()->userApplications()
            ->whereHas('user', function ($q) {
                $q->whereHas('role', function ($q) {
                    $q->whereIn('name', Role::$acquisition_roles);
                });
            })
            ->select('users.id as user_id', DB::raw('CONCAT(first_name," ",last_name) as name'), 'sales_targets.total_calls')
            ->join('users', 'applications.id', '=', 'users.application_id')
            ->leftJoin('sales_targets', 'applications.id', '=', 'sales_targets.application_id')
            ->active();

        $acquisitions_arr = $acquisitions->pluck('name', 'user_id')->toArray();

        $total_calls = CallHistory::select('agent_user_id', DB::raw('COUNT(calls_history.id) as total_calls'))
            ->where('direction', 'outbound')
            ->whereIn('agent_user_id', array_keys($acquisitions_arr))
            ->whereDate('start_at', $selected_day)
            ->groupBy('agent_user_id')
            ->get()
            ->keyBy('agent_user_id')
            ->toArray();

        $data = [];

        foreach ($acquisitions->get() as $acquisition) {
            $data[$acquisition->user_id]['name'] = $acquisition->name;
            $data[$acquisition->user_id]['total_calls_target'] = $acquisition->total_calls ?? SalesTarget::DEFAULT_TOTAL_CALLS_TARGET;
            $data[$acquisition->user_id]['total_calls'] = isset($total_calls[$acquisition->user_id]) ? $total_calls[$acquisition->user_id]['total_calls'] : 0;
        }

        $view = view('templates.crm.admin.dashboard.partials.acquisition_daily_kpi_index', compact('data'))->render();

        return response()->json([
            'view' => $view,
            'message' => 'success',
        ]);
    }

    public function getAcquisitionMonthlyKpi(Request $request): JsonResponse
    {
        $selected_month = date('m', (strtotime($request->acquisition_monthly)));
        $year_of_selected_month = date('Y', (strtotime($request->acquisition_monthly)));

        $acquisitions = Application::query()->userApplications()
            ->select('users.id as user_id', 'applications.id as app_id', DB::raw('CONCAT(first_name , " ", last_name ) as name'))
            ->whereHas('user', function ($q) {
                $q->whereHas('role', function ($q) {
                    $q->whereIn('name', Role::$acquisition_roles);
                });
            })
            ->join('users', 'applications.id', '=', 'users.application_id')
            ->active()
            ->get()
            ->toArray();
        $acquisitions_names = [];
        $acquisitions_app_ids = [];
        $acquisitions_user_ids = [];

        foreach ($acquisitions as $acquisition) {
            $acquisitions_names[$acquisition['user_id']] = $acquisition['name'] ?? null;
            $acquisitions_app_ids[$acquisition['user_id']] = $acquisition['app_id'] ?? null;
            $acquisitions_user_ids[$acquisition['user_id']] = $acquisition['user_id'] ?? null;
        }

        # calls definition : cals from acquisitions to their clients how made a deposit in the selected month / 5
        $calls = CallHistory::select('agent_user_id', DB::raw('COUNT(DISTINCT `client_user_id`) / 5 as calls'))
            ->join('users as agent_user', 'agent_user.id', '=', 'calls_history.agent_user_id')
            ->join('users as client_user', 'client_user.id', '=', 'calls_history.client_user_id')
            ->leftJoin('app_relations', function ($join) {
                $join->on('app_relations.child_app_id', '=', 'client_user.application_id')
                    ->whereRaw('parent_app_id = agent_user.application_id');
            })->whereHas('client', function ($client) use ($selected_month, $year_of_selected_month) {
                $client->whereHas('application', function ($application) use ($selected_month, $year_of_selected_month) {
                    $application->whereHas('oldestApprovedDeposit', function ($transaction) use ($selected_month, $year_of_selected_month) {
                        $transaction->whereMonth('created_at', '=', $selected_month)->whereYear('created_at', '=', $year_of_selected_month);
                    });
                });
            })->where('direction', 'outbound')
            ->whereMonth('start_at', '=', $selected_month)
            ->whereYear('start_at', '=', $year_of_selected_month)
            ->whereIn('agent_user_id', $acquisitions_user_ids)
            ->groupBy('agent_user_id')
            ->get()
            ->keyBy('agent_user_id')
            ->toArray();

        $conversion_rate = [];

        foreach ($acquisitions_app_ids as $acquisition) {
            $clients_without_ftd = AppRelation::query()->where('closer_app_id', $acquisition)
                ->whereDoesntHave('childApplication.firstDeposit', function ($ftd) use ($selected_month, $year_of_selected_month) {
                    $ftd->whereYear('created_at', '=', $year_of_selected_month)->whereMonth('created_at', '<', $selected_month);
                })
                ->whereDoesntHave('childApplication.disabledApplication')
                ->whereDoesntHave('childApplication.archivedApplication')
                ->pluck('child_app_id')
                ->toArray();

            $clients_with_ftd = AppRelation::query()->where('closer_app_id', $acquisition)
                ->whereIn('child_app_id', $clients_without_ftd)
                ->whereDoesntHave('childApplication.firstDeposit', function ($ftd) use ($selected_month, $year_of_selected_month) {
                    $ftd->whereYear('created_at', '=', $year_of_selected_month)->whereMonth('created_at', '=', $selected_month);
                })
                ->whereDoesntHave('childApplication.disabledApplication')
                ->whereDoesntHave('childApplication.archivedApplication')
                ->pluck('child_app_id')
                ->toArray();

            $conversion_rate[$acquisition] = count($clients_without_ftd) ? number_format(((count($clients_without_ftd) - count($clients_with_ftd)) / count($clients_without_ftd)) * 100, 2) : 0;
        }

        $data = [];

        foreach ($acquisitions as $acquisition) {
            $data[$acquisition['user_id']]['name'] = $acquisitions_names[$acquisition['user_id']] ?? '-';
            $data[$acquisition['user_id']]['calls'] = isset($calls[$acquisition['user_id']]) ? $calls[$acquisition['user_id']]['calls'] : 0;
            $data[$acquisition['user_id']]['conversion_rate'] = $conversion_rate[$acquisition['app_id']] ?? 0;
        }

        $view = view('templates.crm.admin.dashboard.partials.acquisition_monthly_kpi_index', compact('data'))->render();

        return response()->json([
            'view' => $view,
            'message' => 'success',
        ]);
    }
}
