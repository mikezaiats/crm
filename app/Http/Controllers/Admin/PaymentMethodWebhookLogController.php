<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\PaymentMethodWebhookLog;
use Illuminate\Http\Request;

class PaymentMethodWebhookLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = PaymentMethodWebhookLog::query();

        if ($request->has('payment_gateway')) {
            $logs->paymentGatewayId($request->get('payment_gateway'));
        }

        if ($request->has('content')) {
            $logs->content($request->get('content'));
        }

        if ($request->has('created_at_from')) {
            $from_date = $request->get('created_at_from');
            $logs->createdAtFrom($from_date);
        }

        if ($request->has('created_at_to')) {
            $to_date = $request->get('created_at_to');
            $logs->createdAtTo($to_date);
        }

        $logs = $logs->with([
            'paymentGateway:id,name',
        ])
        ->latest('id')
        ->paginate();

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.payment_method_webhook_log.index', compact('logs', 'paymentGateways'));
    }

    public function show($id)
    {
        $log = PaymentMethodWebhookLog::query()->with([
            'paymentGateway:id,name',
        ])->findOrFail($id);

        return view('templates.crm.admin.payment_method_webhook_log.edit', compact('log'));
    }
}
