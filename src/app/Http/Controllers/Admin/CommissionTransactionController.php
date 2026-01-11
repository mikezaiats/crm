<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MetaTrader4Enum;
use App\Enums\MetaTrader5Enum;
use Exception;
use App\Models\Role;
use App\Models\ErrorLog;
use App\Models\Security;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Http\Controllers\Controller;
use App\Models\CommissionTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;

class CommissionTransactionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, bool $export = false)
    {
        $transactions = CommissionTransaction::query();

        $disable_fields = false;
        if (in_array($this->user?->role->name, Role::$agent_roles)) {
            $disable_fields = true;
            $transactions->commissionTransactions($this->user->application_id);
        } else {
            $transactions->whereHas('application', function ($a) {
                $a->userApplications();
            });
        }

        $this->applyFilters($transactions, $request);

        $transactions->with([
            'application.mainUser',
            'mtAccount.application.mainUser',
        ])
            ->withAggregate('symbol', 'name')
            ->withAggregate('security', 'name')
            ->withAggregate('tradingPlatform', 'name');
        if ($export) {
            return $transactions;
        }

        $transactions->with([
            'AppAvailableOffer.appOffer',
            'AppAvailableOffer.appOfferScenarioGroup',
            'IbOfferScenarioDetails.OfferScenarioDetail.OfferScenario',
            'application.mainUser',
            'mtAccount.application.mainUser',
        ]);

        $transaction_ids = $transactions->pluck('id')->toArray();
        $transactions = $transactions->orderBy('trade_time', 'desc')->paginate();

        $entry_percent = CommissionTransaction::$ENTRY_PERCENT;
        $receiver_types = CommissionTransaction::$RECEIVER_TYPES;
        $entry_values = CommissionTransaction::$ENTRY_TYPE;
        $paid_values = CommissionTransaction::$COMMISSION_PAID_VALUES;
        $trade_types_values = CommissionTransaction::$TRADE_TYPE_VALUES;
        $order_type_mt4 = MetaTrader4Enum::DEAL_ACTION;
        $order_type_mt5 = MetaTrader5Enum::DEAL_ACTION;
        $trading_platforms = TradingPlatform::all();

        $order_types = array_unique([...$order_type_mt4, ...$order_type_mt5]);
        $securities = Security::pluck('name', 'id')->toArray();
        $entries = CommissionTransaction::$ENTRY_TYPE;

        $data = CommissionTransaction::getData($transaction_ids);

        return view('templates.crm.admin.commission-transaction.index', compact([
            'receiver_types',
            'entries',
            'data',
            'disable_fields',
            'entry_percent',
            'entry_values',
            'data',
            'order_types',
            'request',
            'transactions',
            'paid_values',
            'order_type_mt4',
            'order_type_mt5',
            'trading_platforms',
            'securities',
            'trade_types_values'
        ]));
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function export(Request $request): RedirectResponse
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'commission_transactions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Commission Profit',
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

    public function directClientsCommissions(Request $request): RedirectResponse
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

        // TO DO: switch to the new export
        // FileHelper::exportDataToCsv($export_data, 'Commission Transactions');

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

        # filter by commission direction
        if ($direction = $request->get('direction')) {
            $transactions->direction($direction);
        }

        # filter by client login
        if ($login = $request->get('login')) {
            $transactions->logins($login);
        }

        # filter by entry
        if ($request->get('entry') != null) {
            $transactions->entry($request->get('entry'));
        }

        # filter by referral
        if ($referral = $request->get('referral')) {
            $transactions->whereHas('mtAccount', function ($mt_account) use ($referral) {
                $mt_account->whereHas('application', function ($application) use ($referral) {
                    $application->whereHas('appRelation', function ($app_relation) use ($referral) {
                        $app_relation->whereHas('parentApplication', function ($parent_app) use ($referral) {
                            $parent_app->whereHas('mainUser', function ($user) use ($referral) {
                                $user->name($referral);
                            });
                        });
                    });
                });
            });
        }
    }
}
