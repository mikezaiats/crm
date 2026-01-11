<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use Illuminate\Http\Request;
use App\Models\Cellxpert\Deal;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;

class CellxpertDealController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $deals = Deal::query()
        ->when($request->app_id, function ($query) use ($request) {
            return $query->where('user_id', $request->app_id);
        })
        ->when($request->platform, function ($query) use ($request) {
            return $query->where('trading_platform', $request->platform);
        })
        ->when($request->position_id, function ($query) use ($request) {
            return $query->where('position_id', $request->position_id);
        })
        ->when($request->symbol, function ($query) use ($request) {
            return $query->where('symbol', $request->symbol);
        })
        ->when($request->from_date, function ($query) use ($request) {
            return $query->where('close_date', '>=', $request->from_date);
        })
        ->when($request->to_date, function ($query) use ($request) {
            return $query->where('close_date', '<=', $request->to_date);
        })
        ->latest('id');

        if ($export) {
            return $deals;
        }

        $deals = $deals->paginate();

        return view('templates.crm.admin.data_view.cx_deal', compact('deals', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'cellxpert_deals',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Cellxpert Deals',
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
