<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtGroup;
use App\Models\MtGroupAllocation;
use App\Models\TradingPlatform;
use Exception;
use Illuminate\Http\Request;

class AgentTransactionReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $groups = MtGroup::query()->whereHas('mtAccount')->pluck('id')->toArray();

        $currencies = Currency::query()->whereHas('mtGroups')->pluck('code', 'id')->toArray();

        $query = MtGroup::query()
            ->whereIn('mt_groups.id', $groups)
            ->select([
                'mt_accounts.login as agent_login',
                'mt_groups.id as mt_group_id',
                'mt_groups.mt_account_id as mt_account_id',
                'mt_groups.name as mt_group_name',
                'mt_groups.display_name as mt_group_display_name',
            ])->join('mt_accounts', function ($join) {
                $join->on('mt_accounts.id', '=', 'mt_groups.mt_account_id');
            })
            ->withAggregate('currency', 'code')
            ->withAggregate('tradingPlatform', 'name')
            ->withAggregate('mtGroupAllocation', 'name')
            ->withAggregate('mtGroupAllocation', 'id');

        $exchangeRatesList = [];

        $trading_platform_selected = $request->get('trading_platform');
        if ($trading_platform_selected) {
            $query->where('trading_platform_id', $trading_platform_selected);
        }

        if ($request->has('login')) {
            $login_selected = $request->get('login');
            $query->where('login', $login_selected);
        }

        $currency_selected = $request->get('currency');
        if (!empty($currency_selected)) {
            $query->whereIn('currency_id', $currency_selected);
        }

        $mt_group_selected = $request->get('mt_groups');
        if (!empty($mt_group_selected)) {
            $query->whereIn('mt_groups.id', $mt_group_selected);
        }

        $allocation_selected = $request->get('allocation');
        if (!empty($allocation_selected)) {
            $query->where('mt_group_allocation_id', $allocation_selected);
        }

        if ($request->has('from_date')) {
            $query->where('mt_groups.created_at', '>=', $request->get('from_date'));
        }

        if ($request->has('to_date')) {
            $query->where('mt_groups.created_at', '<=', $request->get('to_date'));
        }

        if ($export) {
            return $query;
        }

        $mt_accounts = $query
            ->with(['mtAccount.metaTraderRealAccount'])
            ->paginate();

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $mt_groups = MtGroup::query()->whereNotNull('mt_account_id')->pluck('name', 'id')->toArray();

        $allocation_names = MtGroupAllocation::select('name', 'id')->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.report_analytic.agent_allocation', compact(
            'request',
            'mt_accounts',
            'trading_platforms',
            'allocation_names',
            'mt_groups',
            'currencies',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'agent_transactions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Agent Commission Report',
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
