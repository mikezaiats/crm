<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Currency;
use App\Models\Application;
use App\Rules\MaxDepositCap;
use Illuminate\Http\Request;
use App\Models\TemporaryFund;
use App\Models\PaymentGateway;
use App\Helpers\TransactionHelper;
use App\Http\Controllers\Controller;
use App\Payments\EfawateercomNew as Efawateercom;

class TemporaryFundController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $statuses = TemporaryFund::$statuses;

        $temporaryFunds = TemporaryFund::query();

        $temporaryFunds->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('name')) {
            $name = $request->get('name');
            $temporaryFunds->whereHas('application', function ($a) use ($name) {
                $a->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('status')) {
            $temporaryFunds->status($request->get('status'));
        }

        if ($request->has('application_id')) {
            $temporaryFunds->appId($request->get('application_id'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $temporaryFunds->createdAtFrom($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $temporaryFunds->createdAtTo($request->get('to_date'));
        }

        if ($request->has('payment_method')) {
            $temporaryFunds->paymentGateway($request->get('payment_method'));
        }

        $payment_methods = PaymentGateway::query()->pluck('name', 'id')->toArray();

        $temporaryFunds = $temporaryFunds
            ->when($request->has('with_executed'), function ($q) {
                $q->withTrashed();
            })
            ->with([
                'user.application.appType',
                'application'
            ])
            ->withAggregate('paymentGateway', 'name')
            ->withAggregate('reqCurrency', 'code')
            ->withAggregate('recCurrency', 'code')
            ->withAggregate('senderMtAccount', 'login')
            ->withAggregate('recMtAccount', 'login')
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.temporary_fund.index', compact(
            'temporaryFunds',
            'statuses',
            'request',
            'payment_methods'
        ));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        $temporaryFund = TemporaryFund::query()
            ->with(['user', 'paymentGateway', 'reqCurrency'])
            ->withTrashed()
            ->findOrFail($id);

        abort_if(!Application::isMyApplication($temporaryFund->application_id), 403);

        $statuses = TemporaryFund::$statuses;

        return view('templates.crm.admin.temporary_fund.edit', compact('temporaryFund', 'statuses'));
    }

    public function edit($id, $readonly = null)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy(Request $request, $id)
    {
        $temporaryFund = TemporaryFund::findOrFail($id);

        abort_if(!Application::isMyApplication($temporaryFund->application_id), 403);

        $temporaryFund->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function execute($id, $action)
    {
        $temporaryFund = TemporaryFund::findOrFail($id);

        switch ($action) {
            case '1':
                TransactionHelper::approve($temporaryFund);

                break;
            case '-1':
                TransactionHelper::reject($temporaryFund);

                break;
        }

        session()->flash('success', trans('content.updated_successfully'));

        return [
            'status' => 'success',
            'redirect_url' => route('temporary-funds.index'),
        ];
    }

    public function generateBillNumber($id)
    {
        $user = User::query()->where('application_id', $id)->firstOrFail();

        $slug = 'e-fawateercom';
        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();
        $payment_currencies = json_decode($paymentGateway->currencies, true);

        $currencies = Currency::getTranslatedContent(Currency::query()->whereIn('id', $payment_currencies)->orderBy('code')->get(), session('locale'));

        return view('templates.crm.admin.temporary_fund.create_bill_number', compact('currencies', 'user'));
    }

    public function storeBillNumber(Request $request, $id)
    {
        $slug = 'e-fawateercom';

        $paymentGateway = PaymentGateway::query()->where('slug', $slug)->firstOrFail();

        $user = User::query()->where('application_id', $id)->firstOrFail();

        $rules = [
            'amount' => ['required', 'numeric'],
            'currency' => 'required|numeric|exists:currencies,id',
        ];

        $deposit = $paymentGateway->getPaymentGatewayException();

        $min_deposit_condition = $deposit['min_deposit'] ? 'min:' . $deposit['min_deposit'] : 'min:1';
        $max_deposit_condition = $deposit['max_deposit'] ? 'max:' . $deposit['max_deposit'] : '';

        # validate min and max deposit
        if (!empty($min_deposit_condition)) {
            $rules['amount'][] = $min_deposit_condition;
        }

        if (!empty($max_deposit_condition)) {
            $rules['amount'][] = $max_deposit_condition;
        }

        $rules['amount'][] = new MaxDepositCap($user);

        $this->validate($request, $rules);

        $amount = $request->get('amount');
        $currency = $request->get('currency');

        $e_fawateercom = new Efawateercom($paymentGateway, $user);
        $bill_num = $e_fawateercom->generateBill($amount, $currency, $user);

        $request->session()->flash('success', trans('content.efawateercom_success', [
            'AMOUNT' => $amount,
            'CURRENCY' => Currency::query()->find($currency)->code,
            'BILL_NUMBER' => $bill_num,
        ]));

        return redirect()->back();
    }
}
