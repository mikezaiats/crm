<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Rules\LoginNumberBelongsToAgent;
use App\Rules\ValidAgentNumber;
use Exception;
use App\Models\Role;
use App\Models\User;
use App\Models\Order;
use App\Models\MtGroup;
use App\Models\MtAccount;
use App\Models\OrderType;
use App\Models\Instrument;
use App\Mail\RejectRequest;
use App\Models\Transaction;
use App\Models\AsicQuestion;
use App\Models\UserDocument;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use App\Mail\NotifyNewRequest;
use App\Rules\ExistsMtAccount;
use App\Models\ProductCategory;
use App\Models\TradingPlatform;
use App\Models\TransactionType;
use App\Models\AppParentRelation;
use App\Helpers\ExchangeRateHelper;
use App\Mail\NotifyCancelUserOrder;
use App\Http\Controllers\Controller;
use App\Models\MtAccountMamAttached;
use App\Models\UserEligibilityTrial;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Mail\NotifyAgentAttachRequest;
use App\Mail\NotifyAgentDetachRequest;
use App\Mail\NotifyClientDetachRequest;
use Illuminate\Support\Facades\Session;
use App\Models\MTSync\Real\MTRealAccount;
use App\Jobs\InternalTransferCashAccountJob;
use App\Jobs\SendInternalTransferRequestMailJob;
use Illuminate\Validation\Rule;

class UserRequestsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function instrument()
    {
        $categories = ProductCategory::getParentAvailableProductCategories();

        return view('templates.crm.members.request-new-instrument', compact('categories'));
    }

    public function storeInstrument(Request $request)
    {
        $user = $this->user;

        $this->validate($request, [
            'symbol' => 'required|string|max:191|regex:/^[a-zA-Z0-9_-]+$/',
            'name' => 'required|string|max:191',
            'category_id' => 'required|exists:product_categories,id,deleted_at,NULL',
        ]);

        try {
            $role = Role::assigneeBasedWorkflow('order', 'request_new_instrument', $user->application->affiliate_website_id);

            $order_type_id = OrderType::query()->where('key', 'request_new_instrument')->value('id');

            $existing_pending_order = Order::query()
                ->where([
                    'user_id' => $user->id,
                    'application_id' => $user->application_id,
                    'order_type_id' => $order_type_id,
                    'status' => Order::STATUS_PENDING,
                ])
                ->exists();

            if ($existing_pending_order) {
                $request->session()->flash('info', trans('content.already_have_pending_request'));

                return back();
            }

            // create new order
            $new_order = Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'order_type_id' => $order_type_id,
                'role_id' => $role->id,
                'status' => Order::STATUS_PENDING,
                'extra_data' => [
                    'symbol' => $request->symbol,
                    'symbol_name' => $request->name,
                    'product_category_id' => $request->category_id,
                ],
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
            ]);

            // send a notification email and cc the account manager
            if ($new_order && $new_order->wasRecentlyCreated() && $role->department_email) {
                $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

                $mail = Mail::to($role->department_email);
                if ($account_manager) {
                    $mail->cc($account_manager);
                }

                $mail->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return back();
    }

    public function report()
    {
        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();

        $product_category_ids = ProductCategory::getAvailableProductCategories()->whereIn('slug', ['etfs', 'us-stocks', 'fr-stocks', 'de-stocks', 'uk-stocks'])->pluck('id')->toArray();

        $instruments = Instrument::whereIn('product_category_id', $product_category_ids)->get();

        return view('templates.crm.members.request-new-report', compact('instruments', 'trading_platforms'));
    }

    public function storeReport(Request $request)
    {
        $user = $this->user;

        $this->validate($request, [
            'trading_platform' => 'required',
            'instrument_ids' => 'required',
            'timeline' => 'required|in:1,3,6,12',
            'language' => 'required|in:english,arabic',
            'details' => 'nullable|string|max:500',
        ]);

        try {
            $role = Role::assigneeBasedWorkflow('order', 'request_new_report', $user->application->affiliate_website_id);

            $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

            // create new order
            $new_order = Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'role_id' => $role->id,
                'order_type_id' => OrderType::query()->where('key', 'request_new_report')->value('id'),
                'status' => Order::STATUS_PENDING,
                'extra_data' => [
                    'trading_platform' => $request->trading_platform,
                    'instrument_ids' => $request->instrument_ids,
                    'timeline' => $request->timeline,
                    'language' => $request->language,
                    'details' => $request->details,
                ],
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
            ]);

            // send a notification email and cc the account manager
            if ($new_order && $role->department_email) {
                $mail = Mail::to($role->department_email);
                if ($account_manager) {
                    $mail->cc($account_manager);
                }

                $mail->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->route('dashboard');
    }

    public function mamAccount()
    {
        $accounts = $this->user->application->mtAccount()->whereHas('mtGroup', function ($q) {
            $q->whereHas('tradingPlatform', function ($t) {
                $t->where('name', 'mt4');
            })->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })
        ->get();

        return view('templates.crm.members.request-open-mam-account', compact('accounts'));
    }

    public function storeMamAccount(Request $request)
    {
        $user = $this->user;

        $agent_account_ids = $user->application->mtAccount()->whereHas('mtGroup', function ($q) {
            $q->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })->pluck('id')->toArray();

        $rules = [
            'login_number' => 'required|exists:mt_accounts,id,deleted_at,NULL|in:' . implode(',', (array) $agent_account_ids),
            'performance_fees' => 'required|integer|between:0,100',
            'commission_fees' => 'required|string|max:191',
            'frequency' => 'required|integer|in:3,6,12',
            'certificate' => 'nullable',
            'terms' => 'required|accepted',
        ];

        if ($user->can('access-asic-regulation')) {
            $rules['certificate'] = 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192';
        }

        $this->validate($request, $rules);

        try {
            $role = Role::assigneeBasedWorkflow('order', 'request_open_mam_account', $user->application->affiliate_website_id);

            $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

            if ($account_manager) {
                $account_manager_email = $account_manager;
            }

            $login_id = $request->login_number;

            $extra_data = [
                'login_number' => $login_id,
                'performance_fees' => $request->performance_fees,
                'commission_fees' => $request->commission_fees,
                'frequency' => $request->frequency,
            ];

            if ($request->hasFile('certificate')) {
                $certificate = $request->file('certificate');
                $file_name = file_upload('/storage/agent-mam-certificates/', $certificate);
                $extra_data['certificate'] = $file_name;
            }

            $order_type_id = OrderType::query()->where('key', 'request_open_mam_account')->value('id');
            if ($order_type_id) {
                $new_order = Order::query()->create([
                    'user_id' => $user->id,
                    'application_id' => $user->application->id,
                    'role_id' => $role->id,
                    'order_type_id' => $order_type_id,
                    'status' => Order::STATUS_PENDING,
                    'extra_data' => $extra_data,
                    'executed_by' => $user->id,
                    'ip_address' => ip_address(),
                ]);
            }

            if ($new_order && $role->department_email) {
                $mail = Mail::to($role->department_email);
                if ($account_manager_email) {
                    $mail->cc($account_manager_email);
                }

                $mail->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->route('dashboard');
    }

    public function attachMam()
    {
        $user = $this->user;

        $trading_accounts = MtAccount::getUserRealMtAccountsNotInAttach($user);

        $mam_accounts = MtAccount::getAvailableParentMamMtAccounts();

        return view('templates.crm.members.request-mam-attach', compact(
            'mam_accounts',
            'trading_accounts'
        ));
    }

    public function storeAttachMam(Request $request)
    {
        $user = $this->user;

        $mam_account_ids = MtAccount::getAvailableParentMamMtAccounts()->pluck('id')->toArray();

        $trading_account_ids = MtAccount::getUserRealMtAccounts()->pluck('id')->toArray();

        $rules = [
            'mam_login' => 'required|in:' . implode(',', (array) $mam_account_ids),
            'login' => 'required|in:' . implode(',', (array) $trading_account_ids),
            'trading_poa' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'profit_tranfer' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'terms' => 'required|accepted',
        ];

        $this->validate($request, $rules);

        try {
            $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

            $assign_role = Role::assigneeBasedWorkflow('order', 'request_mam_attach', $user->application->affiliate_website_id);

            $file_name_trading_poa = null;
            if ($request->hasFile('trading_poa')) {
                $file = $request->file('trading_poa');
                $file_name_trading_poa = file_upload('/storage/mam-attaches/', $file);
            }

            $file_name_profit = null;
            if ($request->hasFile('profit_tranfer')) {
                $file = $request->file('profit_tranfer');
                $file_name_profit = file_upload('/storage/mam-attaches/', $file);
            }

            $new_order = Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application->id,
                'role_id' => $assign_role->id,
                'order_type_id' => OrderType::query()->where('key', 'request_mam_attach')->value('id'),
                'status' => Order::STATUS_PENDING,
                'mt_account_id' => $request->login,
                'extra_data' => [
                    'mam_account_id' => $request->mam_login,
                    'trading_poa' => $file_name_trading_poa,
                    'profit_tranfer' => $file_name_profit,
                ],
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
            ]);

            if ($new_order && $assign_role->department_email) {
                $account_referral = User::getAccountReferral($user->application_id);

                $mail = Mail::to($assign_role->department_email);
                if ($account_manager) {
                    $mail->cc($account_manager);
                }

                $mail->send(new NotifyNewRequest($new_order));

                $mt_account = MtAccount::findOrFail($request->login);

                $mam_account = MtAccount::findOrFail($request->mam_login);

                Mail::to($assign_role->department_email)
                    ->send(new NotifyAgentAttachRequest($new_order, $mt_account, $mam_account, $account_referral));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->route('dashboard');
    }

    public function detachMam()
    {
        $user = $this->user;

        $trading_accounts = MtAccount::getUserRealMtAccountsInAttach($user);

        return view('templates.crm.members.request-mam-detach', compact('trading_accounts'));
    }

    public function storeDetachMam(Request $request)
    {
        $user = $this->user;

        $mam_account_ids = MtAccount::getParentMamMtAccountsInAttach()->pluck('id', 'login')->toArray();
        $trading_account_ids = MtAccount::getUserRealMtAccountsInAttach()->pluck('id')->toArray();

        $rules = [
            'login' => 'required|in:' . implode(',', (array) $trading_account_ids),
            'mam_login' => 'required|in:' . implode(',', array_keys($mam_account_ids ?? [])),
            'terms' => 'required|accepted',
        ];
        $this->validate($request, $rules);

        try {
            $recipient_email = $account_manager_email = null;
            $account_referral = User::getAccountReferral($user->application_id);

            $account_manager = AppParentRelation::getDepartmentManagerEmails($user->application_id);

            $assign_role = Role::assigneeBasedWorkflow('order', 'request_mam_detach', $user->application->affiliate_website_id);

            $new_order = Order::query()->create([
                'user_id' => $user->id,
                'application_id' => $user->application->id,
                'role_id' => $assign_role->id,
                'order_type_id' => OrderType::query()->where('key', 'request_mam_detach')->value('id'),
                'status' => Order::STATUS_PENDING,
                'mt_account_id' => $request->login,
                'extra_data' => [
                    'mam_account_id' => $mam_account_ids[$request->mam_login],
                ],
                'executed_by' => $user->id,
                'ip_address' => ip_address(),
            ]);

            $client_email = $new_order->user->email;

            if ($new_order && $recipient_email) {
                $mail = Mail::to($recipient_email);
                if ($account_manager) {
                    $mail->cc($account_manager);
                }
                $mt_account = MtAccount::findOrFail($request->login);
                $mam_account = $request->mam_login;

                Mail::to($recipient_email)->locale(locale())->send(new NotifyAgentDetachRequest($new_order, $mt_account, $mam_account, $account_referral, locale()));
                Mail::to($client_email)->send(new NotifyClientDetachRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->route('dashboard');
    }

    public function getUserAttachedMamAccount(Request $request)
    {
        $login_id = $request->login_id;
        if ($login_id) {
            $mam_account = MtAccountMamAttached::with(['mamAccount'])->where('mt_account_id', $login_id)->first();
            if ($mam_account) {
                return response()->json([
                    'mam_account' => $mam_account->mamAccount->login,
                ]);
            }
        }
    }

    public function agentExecuteRequest($order_id, $status, Request $request)
    {
        try {
            $statuses = array_flip(Order::$statuses);

            $order = Order::query()->where('id', $order_id)->whereHas('application', function ($a) {
                $a->whereHas('appRelation', function ($p) {
                    $p->where('parent_app_id', $this->user->application_id);
                });
            })->status('0')->department($this->user->role_id)->with(['user'])->first();

            if ($order) {
                $recipient_email = $account_manager_email = null;
                $user_order = $order->user;
                $user_locale = $user_order->language->abbreviation ?? 'en';

                $recipient = Role::getRole('jr-dealing');
                if ($recipient) {
                    $recipient_email = $recipient->department_email;
                }

                $account_manager = AppParentRelation::getDepartmentManagerEmails($this->user->application_id);

                if ($status == 'approve') {
                    $order->role_id = $recipient->id;
                    if ($recipient_email) {
                        $mail = Mail::to($recipient_email);
                        if ($account_manager_email) {
                            $mail->cc($account_manager_email);
                        }
                        $mail->send(new NotifyNewRequest($order));
                    }
                } elseif ($status == 'rejected') {
                    $order->status = (string) $statuses[$status];
                    $mail = Mail::to($order->user->email);
                    if ($account_manager) {
                        $mail->cc($account_manager);
                    }

                    $mail->locale($user_locale)->send(new RejectRequest($user_order, $order, $request['comment'], $user_locale));
                }

                $order->save();
            }
        } catch (Exception $e) {
            Session::flash('fail', trans('content.something_went_wrong'));
        }
    }

    public function clientCancelRequest($id, $type)
    {
        switch ($type) {
            case 'order':
                try {
                    $order = Order::query()->where([
                        'id' => $id,
                        'application_id' => auth()->user()?->application_id,
                    ])->status('0')->with([
                        'user.language',
                        'role',
                    ])->first();

                    if ($order->orderType->key == 'become_sophisticated') {
                        // delete user questions
                        $this->user->application->userEligibility()->whereHas('asicQuestion', function ($a) {
                            $a->where('type', AsicQuestion::WHOLESALE);
                        })->delete();

                        // delete documents
                        $order->user->userDocument()->whereIn('type', UserDocument::$sophisticated_documents)->delete();

                        $trial = $order->user->application->userEligibilityTrial()->where('type', UserEligibilityTrial::WHOLESALE)->first();
                        $trial->pass = null;
                        $trial->changed_at = null;
                        $trial->save();
                    }

                    if ($order) {
                        $user_locale = $order->user->language->abbreviation ?? 'en';
                        $recipient_email = $order->role->department_email;

                        $account_manager = AppParentRelation::getDepartmentManagerEmails(auth()->user()?->application_id);

                        if ($recipient_email) {
                            $mail = Mail::to($recipient_email);
                            if ($account_manager) {
                                $mail->cc($account_manager);
                            }
                            $mail->locale($user_locale)->send(new NotifyCancelUserOrder($order));
                        }

                        $order->status = '-2';
                        $order->save();
                    }
                } catch (Exception $e) {
                    Session::flash('fail', trans('content.something_went_wrong'));
                }

                break;

            case 'transaction':
                $transaction = Transaction::query()
                    ->where([
                        'id' => $id,
                        'application_id' => auth()->user()?->application_id,
                    ])
                    ->status(Transaction::STATUS_PENDING)
                    ->withAggregate('reqCurrency', 'code')
                    ->withAggregate('transactionType', '`key`')
                    ->with([
                        'user.language',
                        'application.mainAppWallet.currency',
                        'senderMtAccount.mtGroup.currency',
                        'senderMtAccount.mtGroup.tradingPlatform',
                    ])
                    ->first();

                if (!$transaction) {
                    return;
                }

                $transaction_type = $transaction->transaction_type_key;
                $from_currency = $transaction->req_currency_code;
                $transfer_amount = $transaction->req_amount;

                switch ($transaction_type) {
                    case in_array($transaction_type, ['deposit', 're_fund', 'bonus']):
                        $transaction->status = Transaction::STATUS_CANCELED;
                        $transaction->save();
                        Session::flash('success', trans('content.transaction_canceled_successfully'));

                        break;

                    case 'withdrawal':
                        $status = false;
                        if ($transaction->senderMtAccount) {
                            // to meta trader account currency
                            $to_currency = $transaction->senderMtAccount->mtGroup->currency->code;

                            $exchange_details = ExchangeRateHelper::getExchangeRate([
                                'transfer_amount' => $transfer_amount,
                                'from_currency' => $from_currency,
                                'to_currency' => $to_currency,
                            ]);

                            // exchange rate is exist
                            if ($exchange_details['status'] == 'success') {
                                $net_amount = $exchange_details['data']['net_amount'];
                                // re deposit to sender account
                                TransactionService::mtDeposit($transaction->sender_mt_account_id, $net_amount, 'Auto Re-deposit');
                                $status = true;
                            }
                        } elseif ($transaction->application->mainAppWallet) {
                            // refund to the wallet
                            $app_wallet = $transaction->application->mainAppWallet;
                            $to_currency = $app_wallet->currency->code;

                            $exchange_details = ExchangeRateHelper::getExchangeRate([
                                'transfer_amount' => $transfer_amount,
                                'from_currency' => $from_currency,
                                'to_currency' => $to_currency,
                            ]);

                            if ($exchange_details['status'] == 'success') {
                                $net_amount = $exchange_details['data']['net_amount'];
                                // re Transfer from MT to Wallet
                                TransactionService::walletDeposit($app_wallet, $net_amount);
                                $status = true;
                            }
                        }

                        if ($status) {
                            $transaction->status = Transaction::STATUS_CANCELED;
                            $transaction->save();
                            Session::flash('success', trans('content.transaction_canceled_successfully'));
                        } else {
                            Session::flash('success', trans('content.something_went_wrong'));
                        }

                        break;

                    default:
                        Session::flash('success', trans('content.something_went_wrong'));

                        break;
                }

                break;
        }
    }

    public function showInternalTransferForm()
    {
        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();

        return view('templates.crm.members.internal_transfer_request', compact('trading_platforms'));
    }

    public function storeInternalTransferForm(Request $request)
    {
        $user = $this->user;

        $valid_request = $this->validate(
            $request,
            [
                'transfer_from' => [
                    'required',
                    'numeric',
                    new ExistsMtAccount($request->trading_platform_from)
                ],
                'transfer_to' => [
                    'required',
                    'numeric',
                    'different:transfer_from',
                    new ExistsMtAccount($request->trading_platform_to)
                ],
                'transfer_amount' => [
                    'required',
                    'numeric',
                    'min:1',
                ],
                'trading_platform_from' => [
                    'required',
                    'exists:trading_platforms,id,deleted_at,NULL',
                ],
                'trading_platform_to' => [
                    'required',
                    'exists:trading_platforms,id,deleted_at,NULL',
                ],
            ]
        );

        // send a request email
        $data['transfer_from'] = $valid_request['transfer_from'];
        $data['transfer_to'] = $valid_request['transfer_to'];
        $data['transfer_amount'] = $valid_request['transfer_amount'];
        $data['user_name'] = $user->full_name;

        // sender data
        $sender_obj = MtAccount::query()->whereHas('mtGroup', function ($t) use ($request) {
            $t->where('trading_platform_id', $request->trading_platform_from);
        })->where('login', $request->transfer_from)->with([
            'mtGroup.currency:id,code',
        ])->first();

        // receiver data
        $receiver_obj = MtAccount::query()->whereHas('mtGroup', function ($t) use ($request) {
            $t->where('trading_platform_id', $request->trading_platform_to);
        })->where('login', $request->transfer_to)->with([
            'mtGroup.currency:id,code',
            'application.mainUser',
        ])->first();

        if (!$sender_obj || !$receiver_obj) {
            $errors = [];

            if (!$sender_obj) {
                $errors['transfer_from'] = trans('content.invalid_account');
            }

            if (!$receiver_obj) {
                $errors['transfer_to'] = trans('content.invalid_account');
            }

            return redirect()->back()->withInput()->withErrors($errors);
        }

        $sender_curr = $sender_obj->mtGroup->currency;
        $sender_entity = $sender_obj->mtGroup->affiliate_website_id;

        $receiver_curr = $receiver_obj->mtGroup->currency;
        $receiver_entity = $receiver_obj->mtGroup->affiliate_website_id;

        // sender and receiver should be from the same entity
        if ($sender_entity != $receiver_entity) {
            $supportEmail = site_config('site_support_email', $user->application?->affiliateWebsite?->name);
            $request->session()->flash('fail', trans('content.internal_transfer_has_credit', ['support_email' => $supportEmail]));

            return redirect()->back();
        }

        // lock to prevent double request
        $lock = Cache::lock(('internal_transfer_' . $sender_obj->id . '_' . $receiver_obj->id), 30);

        // check free margin
        $account_details = MTRealAccount::getAccountInformation($sender_obj);

        if (!$account_details || !isset($account_details['free_margin'])) {
            $lock->release();

            return redirect()->back()->withInput()->withErrors([
                'transfer_from' => trans('content.sender_account_not_active')
            ]);
        }

        $allowed_amount = $account_details['free_margin'];
        // handle the amount from client trading to cash account only
        if ($sender_obj?->mtGroup?->account_type != 'cash') {
            if (($account_details['free_margin'] - $account_details['credit']) > $account_details['balance']) {
                $allowed_amount = $account_details['balance'];
            } else {
                $allowed_amount = $account_details['free_margin'] - $account_details['credit'];
            }
        }

        if ($allowed_amount < $request->transfer_amount) {
            $lock->release();

            return redirect()->back()->withInput()->withErrors([
                'transfer_from' => trans('validation.custom.insufficient_balance')
            ]);
        }

        $exchange_details = ExchangeRateHelper::getExchangeRate([
            'transfer_amount' => $request->transfer_amount,
            'from_currency' => $sender_curr->code,
            'to_currency' => $receiver_curr->code,
        ]);

        if ($exchange_details['status'] != 'success') {
            $lock->release();

            $request->session()->flash('fail', trans('content.something_went_wrong'));

            return redirect()->back();
        }

        $net_amount = $exchange_details['data']['net_amount'];
        $exchange_rate = $exchange_details['data']['exchange_rate'];

        $internal_transfer = TransactionType::query()->where('key', 'internal_transfer')->first();

        $assignedRole = Role::assigneeBasedWorkflow(
            category: 'transaction',
            type: $internal_transfer->name,
            affiliate_website_id: $user->application->affiliate_website_id,
        );

        $transaction = Transaction::query()->updateOrCreate([
            'application_id' => $receiver_obj->application_id,
            'user_id' => $receiver_obj->application?->mainUser?->id,
            'sender_mt_account_id' => $sender_obj->id,
            'rec_mt_account_id' => $receiver_obj->id,
            'role_id' => $assignedRole->id,
            'transaction_type_id' => $internal_transfer->id,
            'req_amount' => $request->transfer_amount,
            'req_currency' => $sender_curr->id,
            'rec_amount' => $net_amount,
            'rec_currency' => $receiver_curr->id,
            'executed_by' => $user->id ?? null,
            'status' => Transaction::STATUS_PENDING,
        ], [
            'account_manager_id' => $receiver_obj->application?->getAccountManager()?->id,
            'exchange_rate' => $exchange_rate,
            'ip_address' => ip_address(),
            'fee' => 0,
        ]);

        if (!$lock->get()) {
            $request->session()->flash('info', trans('content.something_went_wrong'));

            return redirect()->back();
        }

        if (in_array(auth()->user()->role?->display_name, Role::$agent_cash_role_names)
            && ($sender_obj?->mtGroup?->account_type == 'cash' || $receiver_obj?->mtGroup?->account_type == 'cash')) {
            dispatch(new InternalTransferCashAccountJob($transaction));
        }

        // send a notification email
        dispatch(new SendInternalTransferRequestMailJob($transaction));

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        $lock->release();

        return redirect()->back();
    }

    public function showRegisterNewAccountForm()
    {
        return view('templates.crm.members.register_new_account_request');
    }

    public function dynamicLeverage()
    {
        $leverage = array_filter(MtGroup::$leverages, function ($value) {
            return $value >= MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;
        });

        return view('templates.crm.members.dynamic_leverage_request', compact('leverage'));
    }

    public function storeDynamicLeverage(Request $request)
    {
        $leverages = array_filter(MtGroup::$leverages, function ($value) {
            return $value >= MtAccount::MAX_LIMIT_DYNAMIC_LEVERAGE;
        });

        $validated = $request->validate([
            'agent_number' => [
                'required',
                'numeric',
                new ValidAgentNumber()
            ],
            'login_number' => [
                'required',
                'numeric',
                new LoginNumberBelongsToAgent(
                    agentNumberInput: 'agent_number',
                )
            ],
            'leverage' => [
                'required',
                'numeric',
                Rule::in($leverages),
            ]
        ]);

        $user = $this->user;

        $loginNumber = $validated['login_number'];
        $agentNumber = $validated['agent_number'];

        $mtAccount = MtAccount::query()
            ->with([
                'metaTraderRealAccount',
                'application.mainUser',
                'mtGroup',
            ])
            ->realAccounts()
            ->activeAccount()
            ->firstWhere('login', $loginNumber);

        $accountData = $mtAccount->metaTraderRealAccount;

        // check if the account has meta trader record
        if (!$accountData) {
            $request->session()->flash('fail', __('content.something_went_wrong'));

            return redirect()->back();
        }

        if (!in_array($request->leverage, (array) $mtAccount->mtGroup?->leverages)) {
            return redirect()->back()->withInput()->withErrors([
                'leverage' => __('validation.account_invalid_leverage'),
            ]);
        }

        // check if the account already has this leverage
        if ($accountData->leverage == $request->leverage) {
            return redirect()->back()->withInput()->withErrors([
                'login_number' => __('validation.account_already_has_this_leverage'),
            ]);
        }

        $accountHasOpenPositions = $accountData->margin != 0 && ($accountData->balance != $accountData->equity);

        // check if the requested leverage is less than the current leverage , so if true we will check if no positions are open
        if (($request->leverage < $accountData->leverage) && $accountHasOpenPositions) {
            return redirect()->back()->withInput()->withErrors([
                'login_number' => __('validation.account_has_positions'),
            ]);
        }

        $orderType = OrderType::query()->where('key', 'request_dynamic_leverage')->first();

        $orderAlreadyExists = Order::query()
            ->where([
                'mt_account_id' => $mtAccount->id,
                'order_type_id' => $orderType->id,
                'application_id' => $mtAccount->application_id,
                'status' => Order::STATUS_PENDING,
            ])
            ->exists();

        if ($orderAlreadyExists) {
            return redirect()->back()->withInput()->withErrors([
                'login_number' => __('content.request_dynamic_leverage_already_exists'),
            ]);
        }

        try {
            $role = Role::assigneeBasedWorkflow(
                category: 'order',
                type: 'request_dynamic_leverage',
                affiliate_website_id: $user->application->affiliate_website_id
            );

            // create new order
            $new_order = Order::query()->create([
                'user_id' => $mtAccount->application->mainUser->id,
                'application_id' => $mtAccount->application_id,
                'executed_by' => $user->id,
                'role_id' => $role->id,
                'order_type_id' => $orderType->id,
                'status' => Order::STATUS_PENDING,
                'mt_account_id' => $mtAccount->id,
                'extra_data' => [
                    'agent_number' => $agentNumber,
                    'login_number' => $loginNumber,
                    'leverage' => $request->leverage,
                ],
                'ip_address' => ip_address(),
            ]);

            // send a notification email and cc the account manager
            if ($new_order && $role->department_email) {
                Mail::to($role->department_email)->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('success', __('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            ErrorLog::create([
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'table_name' => 'orders->request_dynamic_leverage',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
            ]);

            $request->session()->flash('fail', __('content.something_went_wrong'));
        }

        return redirect()->back();
    }
}
