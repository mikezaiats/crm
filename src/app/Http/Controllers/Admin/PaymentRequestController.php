<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use Exception;
use Illuminate\Http\Request;

class PaymentRequestController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $paymentGateway = PaymentGateway::query()
            ->withSum('totalDeposits', 'usd_amount')
            ->withSum('totalWithdrawals', 'usd_amount');

        if ($request->has('name')) {
            $paymentGateway->name($request->get('name'));
        }

        if ($export) {
            return $paymentGateway;
        }

        $paymentGateway = $paymentGateway->paginate(100);

        return view('templates.crm.admin.payment_request.index', compact('paymentGateway', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'payment_requests',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Payment Request'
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

    private function getApplicationsManagers($available_apps, $roles)
    {
        return $available_apps->whereHas('user', function ($u) use ($roles) {
            $u->whereHas('role', function ($r) use ($roles) {
                $r->whereIn('name', $roles);
            });
        })->active()->get('id');
    }
}
