<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CryptoInternalTransactionsRequest;
use App\Jobs\ProcessDataExportJob;
use App\Models\CryptoInternalTransaction;
use App\Models\ErrorLog;
use App\Models\PaymentGateway;
use Exception;
use Illuminate\Http\Request;

class CryptoInternalTransactionController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $transactions = CryptoInternalTransaction::query();

        if ($request->has('comment')) {
            $transactions->comment($request->get('comment'));
        }

        if ($request->has('to')) {
            $transactions->to($request->get('to'));
        }

        if ($request->has('from')) {
            $transactions->from($request->get('from'));
        }

        if ($request->has('payment_gateway')) {
            $transactions->paymentGateway($request->get('payment_gateway'));
        }

        if ($request->has('type')) {
            $transactions->type($request->get('type'));
        }

        if ($request->has('tx_hash')) {
            $transactions->txHash($request->get('tx_hash'));
        }

        $transactions
            ->withAggregate('paymentGateway', 'name')
            ->withAggregate('user', 'first_name')
            ->withAggregate('user', 'last_name');

        if ($export) {
            return $transactions;
        }

        $transactions = $transactions->latest('id')->paginate();

        $payment_gateways = PaymentGateway::query()->whereIn('slug', PaymentGateway::$crypto_gateways)->pluck('name', 'id');

        $types = CryptoInternalTransaction::$types;

        return view('templates.crm.admin.crypto_internal_transactions.index', compact('transactions', 'request', 'payment_gateways', 'types'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'crypto_internal_transactions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Crypto Internal Transactions',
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

    public function create()
    {
        $types = CryptoInternalTransaction::$types;
        $cryptoPaymentGateways = PaymentGateway::query()
            ->whereIn('slug', PaymentGateway::$crypto_gateways)
            ->get();

        return view('templates.crm.admin.crypto_internal_transactions.create', compact('types', 'cryptoPaymentGateways'));
    }

    public function store(CryptoInternalTransactionsRequest $request)
    {
        $transaction = new CryptoInternalTransaction();
        $transaction->type = $request->type;
        $transaction->tx_hash = $request->tx_hash;
        $transaction->from = $request->from;
        $transaction->to = $request->to;
        $transaction->comment = $request->comment;
        $transaction->executed_by = auth()->user()->id;
        $transaction->amount = request()->get('amount');
        $transaction->payment_gateway_id = $request->gateway_id;
        $transaction->save();

        return redirect()->route('crypto-internal-transactions.index')->with('success', 'Crypto Internal Transaction created successfully.');
    }

    public function destroy($id)
    {
        $transaction = CryptoInternalTransaction::find($id);
        if (!$transaction) {
            session()->flash('success', trans('content.error'));
        }

        $transaction->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
