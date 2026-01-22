<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentGatewayWithdrawalLimit\PaymentGatewayWithdrawalLimitRequest;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayWithdrawalLimit;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use Illuminate\Http\Request;

class PaymentGatewayWithdrawalLimitController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentGatewayWithdrawalLimit::query();

        if ($request->has('payment_gateway_id') && $request->payment_gateway_id != '') {
            $query->where('payment_gateway_id', $request->payment_gateway_id);
        }

        if ($request->has('limit_type') && $request->limit_type != '') {
            $query->where('limit_type', $request->limit_type);
        }

        if ($request->has('limit_interval') && $request->limit_interval != '') {
            $query->where('limit_interval', $request->limit_interval);
        }

        if ($request->has('enabled') && $request->enabled == 1) {
            $query->where('enabled', true);
        }

        $limits = $query->with(['paymentGateway:id,name'])
            ->latest('id')
            ->paginate();

        $paymentGateways = PaymentGateway::query()
            ->where('allow_withdraw', true)
            ->pluck('name', 'id')
            ->toArray();

        return view('templates.crm.admin.payment_gateway_withdrawal_limit.index', compact('limits', 'request', 'paymentGateways'));
    }

    public function create(Request $request)
    {
        $paymentGateways = PaymentGateway::query()
            ->where('allow_withdraw', true)
            ->pluck('name', 'id')
            ->toArray();

        $allCountries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $limitTypes = PaymentGatewayWithdrawalLimit::LIMIT_TYPES;

        $limitIntervals = PaymentGatewayWithdrawalLimit::LIMIT_INTERVALS;

        $selectedPaymentGatewayId = $request->get('payment_gateway_id');

        return view('templates.crm.admin.payment_gateway_withdrawal_limit.create', compact(
            'paymentGateways',
            'allCountries',
            'limitTypes',
            'limitIntervals',
            'selectedPaymentGatewayId'
        ));
    }

    public function store(PaymentGatewayWithdrawalLimitRequest $request)
    {
        $validated = $request->validated();

        PaymentGatewayWithdrawalLimit::query()->create($validated);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('payment-gateway-withdrawal-limits.index');
    }

    public function show($id)
    {
        $readonly = null;

        if (!auth()->user()->can('edit-payment_gateway_withdrawal_limit')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $limit = PaymentGatewayWithdrawalLimit::findOrFail($id);

        $paymentGateways = PaymentGateway::query()
            ->where('allow_withdraw', true)
            ->pluck('name', 'id')
            ->toArray();

        $allCountries = resolve(CountryRepositoryInterface::class)->getAllCountriesGroupedByRegion();

        $limitTypes = PaymentGatewayWithdrawalLimit::LIMIT_TYPES;

        $limitIntervals = PaymentGatewayWithdrawalLimit::LIMIT_INTERVALS;

        return view('templates.crm.admin.payment_gateway_withdrawal_limit.edit', compact(
            'limit',
            'paymentGateways',
            'allCountries',
            'limitTypes',
            'limitIntervals',
            'readonly'
        ));
    }

    public function update(PaymentGatewayWithdrawalLimitRequest $request, $id)
    {
        $limit = PaymentGatewayWithdrawalLimit::findOrFail($id);

        $validated = $request->validated();

        $limit->update($validated);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('payment-gateway-withdrawal-limits.index');
    }

    public function destroy(Request $request, $id)
    {
        $limit = PaymentGatewayWithdrawalLimit::findOrFail($id);
        $limit->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
