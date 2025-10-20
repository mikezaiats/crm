<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\PaymentGateway;
use App\Models\PaymentGatewayException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentGatewayExceptionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $paymentGatewayExceptions = PaymentGatewayException::query();

        if ($request->has('payment_gateway_id')) {
            $paymentGatewayExceptions->paymentGatewayId($request->get('payment_gateway_id'));
        }

        $paymentGatewayExceptions = $paymentGatewayExceptions->latest('id')->paginate();

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway_exception.index', compact('paymentGatewayExceptions', 'request', 'paymentGateways'));
    }

    public function create(Request $request)
    {
        $gateway_id_selected = $request->get('payment_gateway_id');

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();
        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway_exception.create', compact('countries', 'paymentGateways', 'gateway_id_selected', 'request'));
    }

    public function store(Request $request)
    {
        $country_id = $request->get('country_id');
        $payment_gateway_id = $request->get('payment_gateway_id');

        $paymentGatewayException = $this->validate(request(), [
            'deposit_fees' => 'nullable|numeric|between:0,0.99',
            'withdrawal_fees' => 'nullable|numeric|between:0,0.99',
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'payment_gateway_id' => [
                'required',
                'exists:payment_gateways,id,deleted_at,NULL',
                Rule::unique('payment_gateway_exceptions')->where(function ($q) use ($country_id, $payment_gateway_id) {
                    return $q
                        ->where('country_id', $country_id)
                        ->where('payment_gateway_id', $payment_gateway_id)
                        ->whereNull('deleted_at');
                }),
            ],
            'min_deposit' => 'nullable|numeric',
            'max_deposit' => 'nullable|numeric',
            'min_withdrawal' => 'nullable|numeric',
            'max_withdrawal' => 'nullable|numeric',
            'alternative_payment_id' => 'nullable|exists:payment_gateways,id,deleted_at,NULL',
        ]);

        PaymentGatewayException::query()->create($paymentGatewayException);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('payment-gateway-exceptions.index');
    }

    public function show($id)
    {
        $readonly = null;

        if (!$this->user->can('edit-payment_gateway_exception')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $paymentGatewayException = PaymentGatewayException::findOrFail($id);

        $paymentGateways = PaymentGateway::query()->pluck('name', 'id')->toArray();
        $countries = Country::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.payment_gateway_exception.edit', compact('countries', 'paymentGateways', 'paymentGatewayException', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $paymentGatewayException = PaymentGatewayException::findOrFail($id);

        $country_id = $request->get('country_id');
        $payment_gateway_id = $request->get('payment_gateway_id');

        $this->validate(request(), [
            'deposit_fees' => 'nullable|numeric|between:0,0.99',
            'withdrawal_fees' => 'nullable|numeric|between:0,0.99',
            'country_id' => 'required|exists:countries,id,deleted_at,NULL',
            'payment_gateway_id' => [
                'required',
                'exists:payment_gateways,id,deleted_at,NULL',
                Rule::unique('payment_gateway_exceptions')->where(function ($q) use ($id, $country_id, $payment_gateway_id) {
                    return $q
                        ->where('id', '!=', $id)
                        ->where('country_id', $country_id)
                        ->where('payment_gateway_id', $payment_gateway_id)
                        ->whereNull('deleted_at');
                }),
            ],
            'min_deposit' => 'nullable|numeric',
            'max_deposit' => 'nullable|numeric',
            'min_withdrawal' => 'nullable|numeric',
        ]);

        $paymentGatewayException->deposit_fees = $request->deposit_fees;
        $paymentGatewayException->withdrawal_fees = $request->withdrawal_fees;
        $paymentGatewayException->country_id = $request->country_id;
        $paymentGatewayException->payment_gateway_id = $request->payment_gateway_id;
        $paymentGatewayException->max_deposit = $request->max_deposit;
        $paymentGatewayException->min_deposit = $request->min_deposit;
        $paymentGatewayException->min_withdrawal = $request->min_withdrawal;
        $paymentGatewayException->max_withdrawal = $request->max_withdrawal;
        $paymentGatewayException->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('payment-gateway-exceptions.index');
    }

    public function destroy(Request $request, $id)
    {
        $affiliateWebsiteConfig = PaymentGatewayException::findOrFail($id);
        $affiliateWebsiteConfig->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
