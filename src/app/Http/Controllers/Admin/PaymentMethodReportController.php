<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Country;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;

class PaymentMethodReportController extends Controller
{
    private $user;

    public function index(Request $request, $export = 0)
    {
        $all_countries = Country::query()->pluck('name', 'id')->toArray();

        $all_currencies = Currency::query()->pluck('code', 'id')->toArray();

        $affiliate_websites = AffiliateWebsite::query()->pluck('name', 'id')->toArray();

        $methods = PaymentGateway::query()->active();

        if ($request->has('name')) {
            $methods->name($request->get('name'));
        }

        if ($request->has('country')) {
            $methods->country($request->get('country'));
        }

        if ($request->has('currency')) {
            $methods->currency($request->get('currency'));
        }

        $methods = $methods->whereNotIn('slug', ['ingot-bitcoin', 'cash', 'ingotcoin'])->latest('id');

        if ($export) {
            return $methods;
        }

        $methods = $methods->paginate();

        return view('templates.crm.admin.report_analytic.payment_method', compact(
            'request',
            'all_countries',
            'all_currencies',
            'methods',
            'affiliate_websites'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'payment_methods',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Payment Method Report'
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

    public function __constructor()
    {
        $this->user = auth()->user();
    }
}
