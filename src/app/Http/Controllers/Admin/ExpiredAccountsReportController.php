<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ExpiredAccountsReportController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $expired_accounts = User::query();

        if ($request->has('name')) {
            $selected_name = $request->get('name');
            $expired_accounts->name($selected_name);
        }

        if ($request->has('email')) {
            $selected_email = $request->get('email');
            $expired_accounts->email($selected_email);
        }

        $expired_accounts = $expired_accounts->with('userExtra', 'application')->whereHas('userExtra', function ($u) {
            $u->where('expiry_date', '<=', now());
        })->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($export) {
            return $expired_accounts;
        }

        $expired_accounts = $expired_accounts->get();

        return view('templates.crm.admin.report_analytic.expired_account', compact(
            'expired_accounts',
            'request'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'expired_accounts',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Expired Account Report'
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
