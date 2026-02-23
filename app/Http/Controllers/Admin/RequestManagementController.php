<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MtGroupAllowLeverageOptions;
use App\Http\Controllers\Controller;
use App\Mail\NotifyApproveInternalRequest;
use App\Mail\NotifyCancelUserOrder;
use App\Mail\NotifyNewRequest;
use App\Mail\NotifyNewVacationRequest;
use App\Mail\NotifyRejectInternalRequest;
use App\Models\AppParentRelation;
use App\Models\Instrument;
use App\Models\MtAccount;
use App\Models\MtAccountMamAttached;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\TemporaryAssignedLead;
use App\Models\TradingPlatform;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class RequestManagementController extends Controller
{
    public function instrument()
    {
        $platforms = TradingPlatform::all();
        $categories = ProductCategory::getParentAvailableProductCategories();

        return view('templates.crm.admin.request.new-instrument', compact('platforms', 'categories'));
    }

    public function storeInstrument(Request $request)
    {
        $this->validate($request, [
            'symbol' => 'required|string|max:191',
            'name' => 'required|string|max:191',
            'market' => 'required|string|max:191',
            'user_id' => 'required|exists:users,id,deleted_at,NULL',
            'category_id' => 'required|exists:product_categories,id,deleted_at,NULL',
            'platform_id' => 'required|exists:trading_platforms,id,deleted_at,NULL',
        ]);

        $user = User::query()->with([
            'application:id,affiliate_website_id',
        ])->findOrFail($request->user_id);

        $role = Role::assigneeBasedWorkflow('order', 'request_new_instrument', $user->application->affiliate_website_id);

        try {
            $new_order = Order::query()->create([
                'order_type_id' => OrderType::query()->where('key', 'request_new_instrument')->value('id'),
                'user_id' => $user->id,
                'application_id' => $user->application_id,
                'role_id' => $role->id,
                'status' => Order::STATUS_PENDING,
                'extra_data' => [
                    'symbol' => $request->symbol,
                    'symbol_name' => $request->name,
                    'market_name' => $request->market,
                    'trading_platform_id' => $request->platform_id,
                    'product_category_id' => $request->category_id,
                ],
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            if ($new_order && $role->department_email) {
                Mail::to($role->department_email)->send(new NotifyNewRequest($new_order));
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'create_new_request'], $e);

            return back()->with(['fail' => trans('content.cant_process_your_request')]);
        }

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        return redirect()->back();
    }

    public function leverage()
    {
        $platforms = TradingPlatform::all();

        $categories = ProductCategory::getParentAvailableProductCategories();

        $trading_accounts = MtAccount::query()->whereHas('application', function ($a) {
            $a->userApplications();
        })->whereHas('mtGroup', function ($g) {
            $g->whereIn('allow_change_leverage', [
                MtGroupAllowLeverageOptions::YES_INSTANT->value,
                MtGroupAllowLeverageOptions::YES_REQUEST->value,
            ])->whereJsonLength('leverages', '>', 0);
        })->activeAccount()->pluck('login', 'id')->toArray();

        return view('templates.crm.admin.request.change-leverage', compact('trading_accounts', 'categories'));
    }

    public function storeLeverage(Request $request)
    {
        $this->validate($request, [
            'login' => 'required|exists:mt_accounts,id,deleted_at,NULL',
            'leverage' => 'required',
        ]);

        $login_id = $request->get('login');
        $leverage = $request->get('leverage');

        $mt_account = MtAccount::query()->with([
            'mtGroup', 'application.mainUser'
        ])->findOrFail($login_id);

        if (in_array($mt_account->mtGroup?->account_type, $mt_account->mtGroup::NON_LEVERAGE_ACCOUNT_TYPES) || !$mt_account->mtGroup->allow_change_leverage) {
            abort(403);
        }

        $user = $mt_account->application->mainUser;

        $role = Role::assigneeBasedWorkflow('order', 'update_account_leverage', $user->application->affiliate_website_id);

        $new_order = Order::query()->updateOrCreate([
            'application_id' => $mt_account->application_id,
            'order_type_id' => OrderType::query()->where('key', 'update_account_leverage')->value('id'),
            'status' => Order::STATUS_PENDING,
            'mt_account_id' => $login_id,
        ], [
            'user_id' => $user->id,
            'extra_data' => [
                'leverage' => $leverage,
            ],
            'role_id' => $role->id,
            'ip_address' => ip_address(),
            'executed_by' => auth()->user()?->id,
        ]);

        try {
            if ($new_order && $role->department_email) {
                Mail::to($role->department_email)->send(new NotifyNewRequest($new_order));
            }
        } catch (Exception $e) {
            report_error(['table_name' => 'orders'], $e);
        }

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        return back();
    }

    public function getLeverage(Request $request)
    {
        $mt_account = MtAccount::query()->with(['mtGroup'])->find($request->get('id'));

        $platform = $mt_account->mtGroup->tradingPlatform->name;
        $server = $mt_account->mtGroup->tradingServer?->name;
        $login = $mt_account->login;

        $current_equity = $current_leverage = null;

        try {
            $account = MTRealAccount::getAccounts([
                'select_arr' => ['leverage', 'equity'],
                'where_arr' => [
                    ['trading_platform', $platform],
                    ['database_source', $server],
                    ['login', $login],
                ],
            ])->first();
            $current_leverage = $account->leverage;
            $current_equity = $account->equity;
        } catch (Exception $e) {
            report_error(['table_name' => 'mt_accounts'], $e);
        }

        $allowed_leverages = $mt_account->mtGroup->getLeverages($current_equity);

        return [
            'leverages' => $mt_account->mtGroup->leverages,
            'allowed_leverages' => $allowed_leverages,
            'current_leverage' => $current_leverage,
        ];
    }

    // we can attach only mt4 users
    public function attachMam(Request $request)
    {
        $trading_accounts = MtAccount::query()->whereHas('mtGroup', function ($cg) {
            $cg->whereHas('tradingPlatform', function ($t) {
                $t->where('name', 'mt4');
            })->where('account_type', 'real');
        })->whereHas('application', function ($a) {
            $a->whereHas('appRelation', function ($r) {
                $r->whereHas('parentApplication', function ($p) {
                    $p->whereHas('mtAccount', function ($m) {
                        $m->whereHas('mtGroup', function ($pg) {
                            $pg->whereIn('account_type', ['mam', 'pamm', 'lamm']);
                        });
                    });
                });
            })->userApplications();
        })->whereDoesntHave('mtAccountAccountAttach')->pluck('login', 'id')->toArray();

        return view('templates.crm.admin.request.mam-attach', compact('trading_accounts'));
    }

    public function storeAttachMam(Request $request)
    {
        // To validate mt_account
        $trading_accounts = MtAccount::query()->whereHas('mtGroup', function ($cg) {
            $cg->whereHas('tradingPlatform', function ($t) {
                $t->where('name', 'mt4');
            })->where('account_type', 'real');
        })->whereHas('application', function ($a) {
            $a->whereHas('appRelation', function ($r) {
                $r->whereHas('parentApplication', function ($p) {
                    $p->whereHas('mtAccount', function ($m) {
                        $m->whereHas('mtGroup', function ($pg) {
                            $pg->whereIn('account_type', ['mam', 'pamm', 'lamm']);
                        });
                    });
                });
            })->userApplications();
        })->doesntHave('mtAccountAccountAttach')->pluck('id')->toArray();

        // To validate mt_account mam
        $mam_account_ids = [];
        $login_id = $request->login;
        if ($login_id) {
            $login_obj = MtAccount::query()->where('id', $login_id)->with('mtGroup')->first();
            $mam_account_ids = MtAccount::query()->whereHas('mtGroup', function ($cg) use ($login_obj) {
                $cg->whereIn('account_type', ['mam', 'pamm', 'lamm'])
                    ->where('trading_platform_id', $login_obj->mtGroup->trading_platform_id);
            })->whereHas('application', function ($a) use ($login_id) {
                $a->whereHas('parentDealAppRelation', function ($p) use ($login_id) {
                    $p->whereHas('childApplication', function ($c) use ($login_id) {
                        $c->whereHas('mtAccount', function ($m) use ($login_id) {
                            $m->where('id', $login_id);
                        });
                    });
                });
            })->whereHas('application', function ($a) {
                $a->userApplications();
            })->pluck('id')->toArray();
        }

        $rules = [
            'login' => 'required|in:' . implode(',', (array) $trading_accounts),
            'mam_login' => 'required|in:' . implode(',', (array) $mam_account_ids),
            'trading_poa' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'profit_tranfer' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ];

        $this->validate($request, $rules);

        try {
            $mt_account_obj = MtAccount::query()->with('application.user')->find($request->login);
            $mam_account_obj = MtAccount::find($request->mam_login);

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

            $recipient_email = null;
            $account_referral = User::getAccountReferral($mt_account_obj->application_id);
            if ($account_referral) {
                $recipient_email = $account_referral->email;
            }

            $assign_role = Role::getRole('agent');

            $new_order = Order::query()->create([
                'user_id' => $mt_account_obj->application->user->first()->id,
                'application_id' => $mt_account_obj->application_id,
                'role_id' => $assign_role->id,
                'order_type_id' => OrderType::query()->where('key', 'request_mam_attach')->value('id'),
                'status' => Order::STATUS_PENDING,
                'mt_account_id' => $request->login,
                'extra_data' => [
                    'mam_account_id' => $mam_account_obj->id,
                    'trading_poa' => $file_name_trading_poa,
                    'profit_tranfer' => $file_name_profit,
                ],
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            if ($new_order && $recipient_email) {
                Mail::to($recipient_email)->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            report_error(['table_name' => 'orders'], $e);
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->back();
    }

    public function detachMam()
    {
        $trading_accounts = MtAccount::activeAccount()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })->whereHas('mtAccountAccountAttach')
            ->pluck('login', 'id')
            ->toArray();

        return view('templates.crm.admin.request.mam-detach', compact('trading_accounts'));
    }

    public function storeDetachMam(Request $request)
    {
        // To validate mt_account
        $trading_accounts = MtAccount::activeAccount()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })->whereHas('mtAccountAccountAttach')
            ->pluck('id')->toArray();

        // To validate mam mt_account
        $mam_account = MtAccountMamAttached::with(['mamAccount'])
            ->where('mt_account_id', $request->login)
            ->pluck('id')->toArray();

        $rules = [
            'login' => 'required|in:' . implode(',', (array) $trading_accounts),
            'mam_login' => 'required|in:' . implode(',', (array) $mam_account),
            'trading_poa' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
        ];
        $this->validate($request, $rules);

        try {
            $mt_account_obj = MtAccount::query()->where('id', $request->login)->with(['application.user'])->firstOrFail();
            $mam_account_obj = MtAccount::query()->where('login', $request->mam_login)->first();

            $file_name = null;
            if ($request->hasFile('trading_poa')) {
                $file = $request->file('trading_poa');

                $file_name = file_upload('/storage/mam-attaches/', $file);
            }

            $recipient_email = null;
            $account_referral = User::getAccountReferral($mt_account_obj->application_id);
            if ($account_referral) {
                $recipient_email = $account_referral->email;
            }

            $assign_role = Role::getRole('agent');

            $new_order = Order::query()->create([
                'user_id' => $mt_account_obj->application->user->first()->id,
                'application_id' => $mt_account_obj->application_id,
                'role_id' => $assign_role->id,
                'order_type_id' => OrderType::query()->where('key', 'request_mam_detach')->value('id'),
                'status' => Order::STATUS_PENDING,
                'mt_account_id' => $request->login,
                'extra_data' => [
                    'mam_account_id' => $mam_account_obj->id,
                    'trading_poa' => $file_name,
                ],
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            if ($new_order && $recipient_email) {
                Mail::to($recipient_email)->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            report_error(['table_name' => 'orders'], $e);
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->back();
    }

    public function getUserLoginMamAccounts(Request $request)
    {
        $mam_logins = [];

        $login_id = $request->login_id;
        $login_obj = MtAccount::query()->where('id', $login_id)->with('mtGroup')->first();
        if ($login_obj) {
            $mam_logins = MtAccount::query()->whereHas('mtGroup', function ($cg) use ($login_obj) {
                $cg->whereIn('account_type', ['mam', 'pamm', 'lamm'])
                    ->where('trading_platform_id', $login_obj->mtGroup->trading_platform_id);
            })->whereHas('application', function ($a) use ($login_id) {
                $a->whereHas('parentDealAppRelation', function ($p) use ($login_id) {
                    $p->whereHas('childApplication', function ($c) use ($login_id) {
                        $c->whereHas('mtAccount', function ($m) use ($login_id) {
                            $m->where('id', $login_id);
                        });
                    });
                });
            })->whereHas('application', function ($a) {
                $a->userApplications();
            })->pluck('login', 'id')->toArray();
        }

        return [
            'mam_logins' => $mam_logins,
        ];
    }

    public function report()
    {
        $trading_platforms = TradingPlatform::getUserAvailablePlatforms();

        $product_category_ids = ProductCategory::getAvailableProductCategories()->whereNotIn('slug', ['etfs', 'cryptocurrencies'])->pluck('id')->toArray();

        $instruments = Instrument::whereIn('product_category_id', $product_category_ids)->get();

        return view('templates.crm.admin.request.request-new-report', compact('instruments', 'trading_platforms'));
    }

    public function storeReport(Request $request)
    {
        $this->validate($request, [
            'trading_platform' => 'required',
            'instrument_ids' => 'required',
            'timeline' => 'required|in:1,3,6,12',
            'language' => 'required|in:english,arabic',
            'user_id' => 'required|exists:users,id,deleted_at,NULL',
        ]);

        try {
            $user = User::query()->with([
                'application:id,affiliate_website_id',
            ])->findOrFail($request->user_id);

            $role = Role::assigneeBasedWorkflow('order', 'request_new_report', $user->application->affiliate_website_id);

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
                ],
                'executed_by' => auth()->user()?->id,
                'ip_address' => ip_address(),
            ]);

            if ($new_order && $role->department_email) {
                Mail::to($role->department_email)->send(new NotifyNewRequest($new_order));
            }

            $request->session()->flash('info', trans('content.request_was_sent_for_review'));
        } catch (Exception $e) {
            report_error(['table_name' => 'orders'], $e);
            $request->session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect()->back();
    }

    public function vacation()
    {
        return view('templates.crm.admin.request.vacation');
    }

    public function storeVacation(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required',
            'from_date' => 'required|date|after_or_equal:' . now()->format('Y-m-d'),
            'to_date' => 'required|date|after_or_equal:from_date',
        ]);

        $user = User::findOrFail($request->user_id);

        // get requester department manager
        $department_manager = AppParentRelation::query()
            ->whereJsonContains('child_app_ids', (int) $user->application_id)
            ->whereHas('parentApplication', function ($app) {
                $app->whereHas('mainUser', function ($user) {
                    $user->whereHas('role', function ($role) {
                        $role->where('is_manager', 1);
                    });
                });
            })
            ->with('parentApplication.mainUser')->first();

        if (!$department_manager) {
            return back()->with('fail', trans('content.something_went_wrong'));
        }

        $order_type = OrderType::query()->where('key', 'vacation_request')->value('id');
        if (!$order_type) {
            return back()->with('fail', trans('content.something_went_wrong'));
        }

        $department_manager = $department_manager->parentApplication->mainUser;

        $order = Order::query()->create([
            'user_id' => $request->user_id,
            'application_id' => $user->application_id,
            'order_type_id' => $order_type,
            'role_id' => $department_manager->role_id,
            'status' => Order::STATUS_PENDING,
            'ip_address' => ip_address(),
            'extra_data' => [
                'from_date' => $request->from_date,
                'to_date' => $request->to_date,
            ],
        ]);

        if (!$order) {
            return back()->with('fail', trans('content.something_went_wrong'));
        }

        if ($order && $department_manager) {
            Mail::to($department_manager->email)->send(new NotifyNewVacationRequest($order, $department_manager));
        }

        $request->session()->flash('info', trans('content.request_was_sent_for_review'));

        return back();
    }

    public function storeVacationResponse($id, $status, Request $request)
    {
        $order = Order::findOrFail($id);

        $executed_by = auth()->user();

        $requester = User::findOrFail($order->user_id);
        if ($requester->application->temporaryAssignedLeadActiveVacation->first()) {
            // return message this user is on vacation
            Session::flash('info', trans('content.already_in_vacation'));

            return back();
        }

        switch ($status) {
            case '1':
                // get requester role
                $role_id = $requester->role_id;

                // select random team member
                $delegate_app_id = User::query()->where('role_id', $role_id)
                    ->where('id', '!=', $order->user->id)
                    ->whereDoesntHave('application.TemporaryAssignedLead')
                    ->whereDoesntHave('application.disabledApplication')
                    ->whereDoesntHave('application.archivedApplication')
                    ->whereDoesntHave('application.suspendedApplication')
                    ->get();

                if (!$delegate_app_id->isEmpty()) {
                    $delegate_app_id = $delegate_app_id->random(1)->value('application_id');
                } else {
                    Session::flash('info', trans('content.no_team_member_available'));

                    return back();
                }

                // $assignee_app_id by check role and get the next one
                TemporaryAssignedLead::create([
                    'from_id' => $requester->application_id,
                    'to_id' => $delegate_app_id,
                    'from_date' => $order->extra_data['from_date'],
                    'to_date' => $order->extra_data['to_date'],
                ]);

                // store it in new table
                try {
                    Mail::to($requester->email)->send(new NotifyApproveInternalRequest($order, $requester));
                } catch (Exception $e) {
                    report_error(['table_name' => 'notify_approve_internal_request'], $e);
                }

                break;
            case '-1':
                try {
                    Mail::to($requester->email)->send(new NotifyRejectInternalRequest($order, $requester));
                } catch (Exception $e) {
                    report_error(['table_name' => 'notify_reject_internal_request'], $e);
                }

                break;
        }

        Session::flash('success', trans('content.updated_successfully'));

        $order->update(['status' => $status, 'executed_by' => $executed_by->id]);
    }

    public function myRequests()
    {
        $int_requests = Order::query()->whereHas('orderType.internalRequest')->where('user_id', auth()->id())->latest('id')->paginate();

        return view('templates.crm.members.my_requests', compact('int_requests'));
    }

    public function cancelRequest($id, $type)
    {
        switch ($type) {
            case 'order':

                $vacation_request = TemporaryAssignedLead::findOrFail($id);
                $request_from_date = date('Y-m-d', strtotime($vacation_request->from_date));
                $request_to_date = date('Y-m-d', strtotime($vacation_request->to_date));

                $order = Order::query()
                    ->where([
                        'application_id' => auth()->user()?->application_id,
                    ])->whereHas('orderType', function ($t) {
                        $t->where('key', 'vacation_request');
                    })
                    ->whereJsonContains('extra_data', ['to_date' => $request_to_date])
                    ->whereJsonContains('extra_data', ['from_date' => $request_from_date])
                    ->with([
                        'user.language',
                        'role',
                    ])->first();

                if ($order) {
                    $account_manager_email = null;

                    $user_locale = $order->user->language->abbreviation ?? 'en';
                    $recipient_email = $order->role->department_email;

                    $account_manager = User::getAccountManager(auth()->user()?->application_id);
                    if ($account_manager) {
                        $account_manager_email = $account_manager->email;
                    }

                    if ($recipient_email) {
                        $mail = Mail::to($recipient_email);
                        if ($account_manager_email) {
                            $mail->cc($account_manager_email);
                        }
                        $mail->locale($user_locale)->send(new NotifyCancelUserOrder($order));
                    }
                }

                $extra_data = $order->extra_data;
                $extra_data['canceled_at'] = now()->toDateTimeString();
                $order->update(['extra_data' => $extra_data, 'status' => '-2']);
                $vacation_request->update(['canceled_at' => now()->toDateTimeString()]);

                break;
        }

        Session::flash('success', trans('content.request_canceled_successfully'));
    }
}
