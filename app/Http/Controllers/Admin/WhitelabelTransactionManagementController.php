<?php

namespace App\Http\Controllers\Admin;

use App\MetaTrader\MetaTrader4;
use App\MetaTrader\MetaTrader5;
use Exception;
use App\Models\Role;
use App\Models\Currency;
use App\Helpers\MailHelper;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\WhitelabelUser;
use App\Models\TradingPlatform;
use App\Models\TransactionType;
use App\Mail\RequestTransferFund;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\WhitelabelTransaction;

class WhitelabelTransactionManagementController extends Controller
{
    protected $whitelabel;

    private $user;

    public function __construct()
    {
        $this->user = auth()->user();

        if ($this->user) {
            $this->whitelabel = WhitelabelUser::query()
                ->where('user_id', $this->user?->id)
                ->first()?->whitelabel;
        }
    }

    public function index()
    {
        abort(404);
    }

    public function create($transaction_id = null, $readonly = null)
    {
        $transaction = WhitelabelTransaction::find($transaction_id);

        $transaction_types = $this->getTransactionTypes();

        $trading_platforms = $this->getTradingPlatforms();

        $isInternalTransfer = $transaction?->type?->key == 'whitelabel_internal_transfer';

        return view(
            'templates.crm.admin.whitelabel.create-transaction',
            compact(['transaction_types', 'readonly', 'transaction', 'trading_platforms', 'isInternalTransfer'])
        );
    }

    public function show($transaction_id)
    {
        return $this->create($transaction_id, readonly: 'disabled');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'account_number' => 'required|numeric',
            'account_name' => 'required|string',
            'amount' => 'required|numeric',
            'transaction_type_id' => 'required|exists:transaction_types,id',
            'trading_platform_id' => 'required|exists:trading_platforms,id',
        ]);

        $data['application_id'] = $this->user->application_id;
        $data['status'] = WhitelabelTransaction::NEED_CHECK_STATUS;
        $data['whitelabel_id'] = $this->whitelabel->id;
        $data['ip_address'] = $request->ip();

        $whitelabelTransaction = WhitelabelTransaction::query()->create($data);

        if ($whitelabelTransaction->wasRecentlyCreated && $this->user->can('execute-whitelabel_transaction')) {
            $this->executeTransaction($whitelabelTransaction->id);
        }

        $request->session()->flash('success', trans('content.successfully_execute_whitelabel_transaction'));

        return to_route('whitelabel.pending-transactions');
    }

    public function pendingTransactions()
    {
        $transaction_types = $this->getTransactionTypes(all_types: true);

        $transactions = WhitelabelTransaction::query()
            ->withAggregate('type', 'name')
            ->withAggregate('tradingPlatform', 'name')
            ->where('status', WhitelabelTransaction::PENDING_STATUS)
            ->where('whitelabel_id', $this->whitelabel?->id)
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.whitelabel.pending-transactions', compact('transactions'));
    }

    public function transactionsHistory(Request $request)
    {
        $transaction_types = $this->getTransactionTypes(all_types: true);

        $transactions = WhitelabelTransaction::query()
            ->withAggregate('type', 'name')
            ->where('whitelabel_id', $this->whitelabel?->id)
            ->filters($request)
            ->latest('id')
            ->paginate();

        $statuses = WhitelabelTransaction::getStatuses();

        return view('templates.crm.admin.whitelabel.transactions-history', compact([
            'transactions', 'request', 'transaction_types', 'statuses',
        ]));
    }

    public function submitExecuteTransaction($transaction_id, $status = 1)
    {
        try {
            $this->executeTransaction($transaction_id, $status);

            return to_route('whitelabel.pending-transactions')->with([
                'success' => trans('content.successfully_execute_whitelabel_transaction'),
            ]);
        } catch (Exception $e) {
            report_error(['table_name' => 'transactions'], $e);

            return to_route('whitelabel.pending-transactions')->with([
                'fail' => trans('content.cant_process_your_transaction'),
            ]);
        }
    }

    private function executeTransaction($transaction_id, $status = 1)
    {
        $whitelabelTransaction = WhitelabelTransaction::query()
            ->with([
                'whitelabel',
            ])
            ->withAggregate('tradingPlatform', 'name')
            ->findOrFail($transaction_id);

        if ($status == '1') {
            $usd_currency_id = Currency::query()->where('code', 'USD')->value('id');
            $tx_id = 'WLT-' . strtoupper($whitelabelTransaction->trading_platform_name) . '-' . $whitelabelTransaction->id;

            // create transaction in ingot
            $transaction = Transaction::query()->updateOrCreate([
                'transaction_type_id' => $whitelabelTransaction->transaction_type_id,
                'application_id' => $whitelabelTransaction->application_id,
                'req_amount' => $whitelabelTransaction->amount,
                'req_currency' => $usd_currency_id,
                'extra_transaction_id' => $tx_id,
                'status' => Transaction::STATUS_PENDING,
            ], [
                'account_manager_id' => $whitelabelTransaction->application?->getAccountManager()?->id,
                'user_id' => auth()->id(),
                'rec_amount' => $whitelabelTransaction->amount,
                'rec_currency' => $usd_currency_id,
                'role_id' => Role::query()->whereName('hedging')->value('id'),
                'ip_address' => ip_address(),
                'extra_details' => [
                    'is_whitelabel' => true,
                    'whitelabel_id' => $whitelabelTransaction->whitelabel->id,
                    'whitelabel_name' => $whitelabelTransaction->whitelabel->name,
                    'whitelabel_account_number' => $whitelabelTransaction->account_number,
                    'whitelabel_account_name' => $whitelabelTransaction->account_name,
                    'whitelabel_trading_platform_id' => $whitelabelTransaction->trading_platform_id,
                    'whitelabel_trading_platform_name' => strtoupper($whitelabelTransaction->trading_platform_name),
                ],
                'fee' => 0
            ]);

            if ($transaction->wasRecentlyCreated) {
                // update white label transaction
                $whitelabelTransaction->update([
                    'transaction_id' => $transaction->id,
                    'status' => WhitelabelTransaction::PENDING_STATUS,
                ]);

                // send notification
                MailHelper::sendTransactionNotification($transaction);
            }
        } else {
            $whitelabelTransaction->update([
                'status' => WhitelabelTransaction::REJECTED_STATUS,
            ]);
        }
    }

    private function getTransactionTypes($all_types = false)
    {
        $allowedTypes = ['whitelabel_deposit', 'whitelabel_withdrawal'];

        if ($all_types && $this->user->can('internal-transfer-request-whitelabel_transaction')) {
            $allowedTypes[] = 'whitelabel_internal_transfer';
        }

        return TransactionType::query()
            ->whereIn('key', $allowedTypes)
            ->get() ?? collect();
    }

    private function getTradingPlatforms()
    {
        if (!$this->whitelabel?->whitelabelTradingPlatforms) {
            return [];
        }

        return TradingPlatform::query()
            ->whereIn('id', $this->whitelabel?->whitelabelTradingPlatforms
            ?->pluck('trading_platform_id')
            ?->toArray())->get() ?? [];
    }

    public function showInternalTransferRequestForm()
    {
        $trading_platforms = $this->getTradingPlatforms();

        return view('templates.crm.admin.whitelabel.internal_transfer_email_request', compact('trading_platforms'));
    }

    public function sendInternalTransferRequest(Request $request)
    {
        $user = $this->user;

        $tradingPlatforms = $this->getTradingPlatforms()->pluck('id')->implode(',');

        $valid_request = $request->validate([
            'transfer_from' => 'required|numeric|different:transfer_to',
            'transfer_to' => 'required|numeric|different:transfer_from',
            'transfer_amount' => 'required|numeric|min:1',
            'trading_platform_id' => 'required|exists:trading_platforms,id|in:' . $tradingPlatforms,
        ]);

        $transferFrom = $request->input('transfer_from');
        $transferTo = $request->input('transfer_to');

        $whitelabelPlatform = $this->whitelabel->whitelabelTradingPlatforms()
            ->where('trading_platform_id', $request->trading_platform_id)
            ->first();

        if (!$whitelabelPlatform->tradingServer) {
            $request->session()->flash('fail', trans('content.there_is_no_trading_server_associated_with_your_account'));

            return redirect()->back();
        }

        $metaTrader = match (strtoupper($whitelabelPlatform->tradingPlatform?->name)) {
            'MT4' => new MetaTrader4(),
            'MT5' => new MetaTrader5(),
        };

        // check if the sender and receiver are valid and active accounts
        // Get sender client information
        $senderClient = json_decode($metaTrader->getClientInformation(
            login: $transferFrom,
            group: $whitelabelPlatform->tradingServer
        ), true);

        if ($senderClient['status'] != 'success') {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'transfer_from' => __('validation.invalid', ['attribute' => 'transfer from'])
                ]);
        }

        // Get receiver client information
        $receiverClient = json_decode($metaTrader->getClientInformation(
            login: $transferTo,
            group: $whitelabelPlatform->tradingServer
        ), true);

        if ($receiverClient['status'] != 'success') {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'transfer_to' => __('validation.invalid', ['attribute' => 'transfer to'])
                ]);
        }

        // if the sender is whitelable agent, the recevier should be a client under this agent
        // if the sender and receiver are clients, they should be under the same agent with same name

        $is_sender_agent = data_get($senderClient, 'data.Login') == $whitelabelPlatform->agent_account;

        $is_receiver_under_agent = data_get($receiverClient, 'data.Agent') == $whitelabelPlatform->agent_account;

        $sender_name = data_get($senderClient, 'data.Name');

        $receiver_name = data_get($receiverClient, 'data.Name');

        if ($is_sender_agent && !$is_receiver_under_agent) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'transfer_to' => __('content.receiver_must_be_under_agent')
                ]);
        }

        if (!$is_sender_agent && ($sender_name != $receiver_name || !$is_receiver_under_agent)) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'transfer_to' => __('content.must_be_same_client')
                ]);
        }

        $transaction_type = TransactionType::query()
            ->where('key', 'whitelabel_internal_transfer')
            ->first();

        if (!$transaction_type) {
            $request->session()->flash('fail', trans('content.request_failed'));

            return redirect()->back();
        }

        $usd_currency_id = Currency::query()->where('code', 'USD')->value('id');
        $account_manager = $user->getAccountManager();

        $applicationId = $user->application_id;

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $transaction_type->name,
            affiliate_website_id: $user->application->affiliate_website_id,
        );

        // create transaction in ingot
        $transaction = Transaction::query()->create([
            'transaction_type_id' => $transaction_type->id,
            'application_id' => $applicationId,
            'user_id' => auth()->id(),
            'req_amount' => $valid_request['transfer_amount'],
            'req_currency' => $usd_currency_id,
            'rec_amount' => $valid_request['transfer_amount'],
            'rec_currency' => $usd_currency_id,
            'role_id' => $assignedRole->id,
            'ip_address' => ip_address(),
            'account_manager_id' => $account_manager->application_id ?? null,
            'extra_details' => [
                'is_whitelabel' => true,
                'whitelabel_id' => $this->whitelabel->id,
                'trading_platform_id' => $valid_request['trading_platform_id'],
                'sender_mt_login' => $valid_request['transfer_from'],
                'receiver_mt_login' => $valid_request['transfer_to'],
            ],
            'fee' => 0,
            'status' => Transaction::STATUS_PENDING,
            'exchange_rate' => 1,
        ]);

        WhitelabelTransaction::query()->create([
            'transaction_id' => $transaction->id,
            'whitelabel_id' => $this->whitelabel->id,
            'transaction_type_id' => $transaction_type->id,
            'application_id' => $applicationId,
            'trading_platform_id' => $valid_request['trading_platform_id'],
            'account_number' => $valid_request['transfer_from'],
            'to_account_number' => $valid_request['transfer_to'],
            'amount' => $valid_request['transfer_amount'],
            'status' => WhitelabelTransaction::PENDING_STATUS,
            'ip_address' => ip_address(),
        ]);

        try {
            // send a request email
            if ($assignedRole->department_email) {
                $mail = Mail::to($assignedRole->department_email);

                if ($account_manager) {
                    $mail->cc($account_manager->email);
                }

                $mail->send(new RequestTransferFund([
                    'user_name' => auth()->user()->full_name ?? null,
                    'transfer_from' => $valid_request['transfer_from'],
                    'transfer_to' => $valid_request['transfer_to'],
                    'transfer_amount' => $valid_request['transfer_amount'],
                ]));
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'transactions'], $e);
        }

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        return redirect()->back();
    }
}
