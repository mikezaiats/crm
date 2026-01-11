<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use App\Http\Controllers\Controller;
use App\Models\CommissionTransaction;
use App\Models\Security;
use App\Models\TradingPlatform;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommissionsReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, bool $export = false)
    {
        $disable_fields = true;

        $transactions = CommissionTransaction::query();
        $transactions->commissionTransactions($this->user->application_id);

        $this->applyFilters($transactions, $request);

        $transactions = $transactions
            ->withAggregate('symbol', 'name')
            ->withAggregate('security', 'name')
            ->withAggregate('tradingPlatform', 'name')
            ->with([
                'symbol',
                'security',
                'application',
                'application.mainUser',
                'tradingPlatform',
                'mtAccount.application.mainUser',
            ]);

        if ($export) {
            return $transactions;
        }

        $transaction_ids = $transactions->pluck('id')->toArray();
        $receiver_types = CommissionTransaction::$RECEIVER_TYPES;
        $transactions = $transactions->orderBy('trade_time', 'desc')->paginate();
        $entry_percent = CommissionTransaction::$ENTRY_PERCENT;
        $entry_values = CommissionTransaction::$ENTRY_TYPE;
        $paid_values = CommissionTransaction::$COMMISSION_PAID_VALUES;

        $order_type_mt4 = MetaTrader4Enum::DEAL_ACTION;
        $order_type_mt5 = MetaTrader5Enum::DEAL_ACTION;
        $trade_types_values = CommissionTransaction::$TRADE_TYPE_VALUES;
        $trading_platforms = TradingPlatform::all();

        $order_types = array_unique([...$order_type_mt4, ...$order_type_mt5]);
        $securities = Security::pluck('name', 'id')->toArray();
        $entries = CommissionTransaction::$ENTRY_TYPE;

        $data = CommissionTransaction::getData($transaction_ids);

        return view('templates.crm.admin.commission-transaction.index', compact('entries', 'receiver_types', 'data', 'disable_fields', 'entry_percent', 'entry_values', 'order_types', 'request', 'transactions', 'paid_values', 'order_type_mt4', 'order_type_mt5', 'trading_platforms', 'securities', 'trade_types_values'));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function export(Request $request): RedirectResponse
    {
        $transactions = $this->index($request, true);

        $export_data = [];
        $transactions_count = 0;
        $transactions = $transactions->get();

        foreach ($transactions as $transaction) {
            $export_data[$transactions_count]['Ticket'] = $transaction->ticket_id;
            $export_data[$transactions_count]['Trade Type'] = $transaction->trade_type;
            $export_data[$transactions_count]['Symbol'] = $transaction->symbol?->name;
            $export_data[$transactions_count]['Security'] = $transaction->security?->name;
            $export_data[$transactions_count]['Client'] = $transaction->mtAccount?->application?->mainUser?->full_name;
            $export_data[$transactions_count]['Commission'] = $transaction->commission;
            $export_data[$transactions_count]['Agent'] = $transaction->application?->mainUser?->full_name . '-' . $transaction->commission_receiver;
            $export_data[$transactions_count]['Price'] = $transaction->price;
            $export_data[$transactions_count]['Contract Size'] = $transaction->contract_size;
            $export_data[$transactions_count]['Volume'] = $transaction->trade_volume;
            $export_data[$transactions_count]['Trade Time'] = $transaction->trade_time;
            $export_data[$transactions_count]['Trading Platform'] = $transaction->tradingPlatform?->name;
            $transactions_count++;
        }

        return back();
    }

    /**
     * @param Builder $transactions
     * @param Request $request
     * @return void
     */
    protected function applyFilters(Builder $transactions, Request $request)
    {
        # filter by ticket
        if ($ticket_id = $request->get('ticket_id')) {
            $transactions->ticket($ticket_id);
        }

        # filter by receiver type
        if ($receiver = $request->get('receiver_type')) {
            $transactions->ReceiverType($receiver);
        }

        # filter by symbol
        if ($symbol = $request->get('symbol')) {
            $transactions->symbol($symbol);
        }

        # filter by security
        if ($security = $request->get('security')) {
            $transactions->security($security);
        }

        # filter by client
        if ($commission = $request->get('commission')) {
            $transactions->commission($commission);
        }

        # filter by client
        if ($client = $request->get('client')) {
            $transactions->client($client);
        }

        # filter by agent
        if ($agent = $request->get('agent')) {
            $transactions->agent($agent);
        }

        # filter by trade volume
        if ($volume = $request->get('trade_volume')) {
            $transactions->tradeVolume($volume);
        }

        # filter by trade time
        if ($request->hasAny(['trade_time_from', 'trade_time_to'])) {
            $from = $request->get('trade_time_from');
            $to = $request->get('trade_time_to');
            $transactions->tradeTime($from, $to);
        }

        # filter by trading platform
        if ($platform_id = $request->get('trading_platform')) {
            $transactions->tradingPlatform($platform_id);
        }

        # filter by paid
        if ($paid = $request->get('paid')) {
            $transactions->paid($paid);
        }

        # filter by order type
        if ($type = $request->get('order_type')) {
            $transactions->orderType($type);
        }
    }
}
