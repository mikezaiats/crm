<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\AppType;
use App\Models\Comment;
use App\Models\Country;
use App\Models\Currency;
use App\Models\EmailTag;
use App\Models\ErrorLog;
use App\Models\IbOffer;
use App\Models\Instrument;
use App\Models\MtGroup;
use App\Models\Order;
use App\Models\OrderType;
use App\Models\PageView;
use App\Models\PaymentGateway;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\TemporaryData;
use App\Models\TradingPlatform;
use App\Models\TranslationModel;
use App\Models\User;
use App\Models\UserDocument;
use App\Payments\Cellulant;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Repositories\Interfaces\OrderTypeRepositoryInterface;
use App\Repositories\Interfaces\RegulationEntityRepositoryInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $statuses = Order::$statuses;

        $email_keys = EmailTag::query()->where('type', 'order')->pluck('key', 'id')->toArray();

        $orders = Order::query();

        $executed_users = Order::query()
            ->whereNotNull('executed_by')
            ->distinct('executed_by')
            ->pluck('executed_by')
            ->toArray();

        $account_managers = User::query()
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })
            ->whereIntegerInRaw('id', $executed_users)
            ->whereHas('role', function ($r) {
                $r->whereNotIn('name', Role::$client_roles);
            })
            ->select(DB::raw("CONCAT(first_name,' ',last_name) AS name"), 'id')
            ->orderBy('name', 'ASC')
            ->get()
            ->pluck('name', 'id')
            ->toArray();

        $orders->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('user_name')) {
            $name = $request->get('user_name');
            $orders->whereHas('application', function ($a) use ($name) {
                $a->whereHas('user', function ($u) use ($name) {
                    $u->name($name);
                })->orWhereHas('company', function ($c) use ($name) {
                    $c->name($name);
                });
            });
        }

        if ($request->has('executed_by')) {
            $executed_by_selected = $request->get('executed_by');
            $orders->where('executed_by', $executed_by_selected);
        }

        if ($request->has('department')) {
            $department_selected = $request->get('department');
            $orders->whereHas('role', function ($q) use ($department_selected) {
                $q->displayName($department_selected);
            });
        }

        if ($request->has('order')) {
            $order_type = $request->get('order');
            $orders->order($order_type);
        }

        if ($request->has('tag')) {
            $tag = $request->get('tag');
            $orders->emailTagId($tag);
        }

        if ($request->has('referral')) {
            $referral_selected = $request->get('referral');
            $orders->whereHas('application', function ($app) use ($referral_selected) {
                $app->referral($referral_selected);
            });
        }

        if ($request->has('entity')) {
            $entity = $request->get('entity');
            $orders->entity($entity);
        }

        if ($request->has('created_at_from')) {
            $from_date = $request->get('created_at_from');
            $orders->createdAtFrom($from_date);
        }

        if ($request->has('created_at_to')) {
            $to_date = $request->get('created_at_to');
            $orders->createdAtTo($to_date);
        }

        if ($request->has('app_ids')) {
            $app_ids = $request->get('app_ids');
            $orders->whereIntegerInRaw('application_id', array_map('trim', explode(',', $app_ids)));
        }

        if ($request->has('status')) {
            $orders->status($request->get('status'));
        }

        if ($request->has('country')) {
            $orders->whereHas('user', function ($c) use ($request) {
                $c->whereIntegerInRaw('country_id', $request->get('country'));
            });
        }

        if ($request->has('citizenship')) {
            $orders->whereHas('user', function ($c) use ($request) {
                $c->whereIntegerInRaw('citizenship_id', $request->get('citizenship'));
            });
        }

        $orders = $orders->latest('id')->with([
            'user',
            'executedBy:id,first_name,last_name',
            'application.appRelation.followerApplication.mainUser',
            'application.appRelation.closerApplication.mainUser',
            'user.application.appType',
            'user.application.company',
            'user.country:id,name',
            'orderType:id,name,key',
            'orderLog',
            'application.affiliateWebsite.regulationEntity',
            'role:id,display_name',
            'executedAt',
        ]);

        if ($export) {
            return $orders;
        }

        $orders = $orders->paginate();

        $orders_types = resolve(OrderTypeRepositoryInterface::class)->getAllPluckNameAndId();

        $entities = resolve(RegulationEntityRepositoryInterface::class)->getAllActivePluckNameAndId();

        $countries = resolve(CountryRepositoryInterface::class)->getAllCountriesPluckNameAndId();

        return view(
            'templates.crm.admin.order.index',
            compact(
                'orders',
                'statuses',
                'request',
                'orders_types',
                'email_keys',
                'entities',
                'account_managers',
                'countries'
            )
        );
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;

        $order = Order::query()->with([
            'orderLog.role:id,display_name',
            'orderLog.executedBy:id,first_name,last_name',
            'orderType',
            'comments',
            'mtAccount.mtGroup.tradingPlatform',
            'viewers.user.role',
        ])->findOrFail($id);

        PageView::createView($order);

        $auth_user = $this->user;

        if (!$auth_user->can('edit-order') || !$order->checkRoleAccess($auth_user)) {
            $readonly = 'disabled';
        }

        return $this->edit($order, $locale, $readonly);
    }

    public function edit(Order $order, $locale, $readonly = null)
    {
        $auth_user = $this->user;

        $payment_gateway = $currency = $country = null;

        $selected_user_id = request('user_id');

        $roles = Role::query()->where('is_department', 1)->pluck('display_name', 'id')->toArray();

        $statuses = Order::$statuses;

        $orders = TranslationModel::getTranslatedContent(OrderType::all(), session('locale'));

        $ib_offer = $countries = null;

        $new_data = $old_data = $user_eligibilities = $users_info = $app_users = $mt_group_details = $mt_account_leverage = $extra_data = $trading_platforms = $partner_data = $currencies = [];
        $withdraw_options = $is_bank_payment = null;

        $trading_platform = $product_category = $report_instruments = null;

        $departments = Role::getAuthDeptRoles($auth_user);

        $types = UserDocument::$document_types;

        $countries = Country::getCountries();

        $application = $order->application;

        $profile_strength_details = json_decode($application->profile_strength, true);

        $comments = $order->comments()->with(['commenter', 'commentLog']);
        if (in_array(auth()->user()?->role?->name, Comment::$following_roles)) {
            $comments = $comments->withTrashed();
        }

        $order_user = $application->user->first()->getUserHolderName();

        $viewers = $order->viewers->sortByDesc('created_at');

        switch ($order->orderType->key) {
            case 'complete_ib_offer':
                $ib_application_id = $order->application_id;
                $ib_offer = IbOffer::query()->where('application_id', $ib_application_id)->first();
                $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();
                $currencies = Currency::getWalletableCurrenciesBasedWebsite()->pluck('code', 'id')->toArray();
                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                }

                break;

            case 'update_profile_information':
                $data = TemporaryData::withTrashed()->where('order_id', $order->id)->first();
                if ($data) {
                    $new_data = json_decode($data->new, true);
                    $old_data = json_decode($data->old, true);
                    $countries = Country::query()->pluck('name', 'id')->toArray();

                    foreach ($new_data as $k => &$item) {
                        $item = ($k == 'country_id' || $k == 'citizenship_id') ? ($countries[$item] ?? $item) : $item;
                    }

                    foreach ($old_data as $k => &$item) {
                        $item = ($k == 'country_id' || $k == 'citizenship_id') ? ($countries[$item] ?? $item) : $item;
                    }
                }

                break;

            case 'open_a_real_account':
                $extra_data = $order->extra_data;
                if ($extra_data && array_key_exists('mt_group_id', $extra_data)) {
                    $mt_group_details = MtGroup::query()->where('id', $extra_data['mt_group_id'])->with(['currency', 'tradingPlatform'])->first();
                }

                break;

            case 'update_account_leverage':
                $extra_data = $order->extra_data;
                if ($extra_data && !empty($extra_data) && array_key_exists('leverage', $extra_data)) {
                    $mt_account_leverage = $extra_data['leverage'];
                }

                $mt_account = $order->mtAccount;
                if ($mt_account) {
                    $mt_account_login = $mt_account->login;
                    $mt_account_platform = $mt_account->mtGroup->tradingPlatform->name;
                }

                break;

            case 'join_partnership_program':
                $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();
                $currencies = Currency::getWalletableCurrenciesBasedWebsite()->pluck('code', 'id')->toArray();
                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                }

                break;

            case 'request_new_instrument':
                if ($order->extra_data) {
                    append_attributes($order, $order->extra_data);
                }
                $trading_platform = TradingPlatform::query()->where('id', $order->trading_platform_id)->value('name');
                $product_category = ProductCategory::query()->where('id', $order->product_category_id)->value('name');

                break;

            case 'request_new_report':
                $extra_data = $order->extra_data;

                if ($extra_data) {
                    append_attributes($order, $extra_data);
                }
                $report_instruments = Instrument::whereIn('id', $order->instrument_ids)->pluck('symbol')->toArray();

                break;

            case 'update_financial_information':
                $extra_data = $order->extra_data;

                $withdraw_options = Cellulant::$withdraw_options;
                $is_bank_payment = false;
                $payment_type = $order->getPaymentGateway()->slug;

                if ($payment_type == 'cellulant') {
                    $countries = Country::query()->whereIn('country_code', array_values(Cellulant::$countries))->with([
                        'bankTransferSpecs'
                    ])->get();
                } else {
                    $countries = Country::getCountries(all:true, with_relations:['bankTransferSpecs']);
                }

                if (in_array($payment_type, PaymentGateway::$required_bank_gateways) || in_array($payment_type, PaymentGateway::$walletes)) {
                    $is_bank_payment = true;
                }
                if ($extra_data) {
                    append_attributes($order, $extra_data);
                }
                $readonly = 'disabled';

                break;

            case 'change_application_type':
                $extra_data = $order->extra_data;

                if ($extra_data) {
                    $appTypes = AppType::query()
                        ->translated()
                        ->whereIn('id', [$extra_data['old_app_type_id'], $extra_data['new_app_type_id']])
                        ->pluck('display_name', 'id')
                        ->toArray();

                    append_attributes($order, [
                        'old_app_type' => $appTypes[$extra_data['old_app_type_id']] ?? '',
                        'new_app_type' => $appTypes[$extra_data['new_app_type_id']] ?? '',
                    ]);
                }

                $readonly = 'disabled';

                break;
        }

        $data_view = compact(
            'viewers',
            'application',
            'order',
            'departments',
            'statuses',
            'old_data',
            'new_data',
            'ib_offer',
            'types',
            'countries',
            'order_user',
            'is_bank_payment',
            'withdraw_options',
            'profile_strength_details',
            'users_info',
            'readonly',
            'mt_group_details',
            'mt_account_leverage',
            'comments',
            'trading_platforms',
            'currencies',
            'roles',
            'orders',
            'selected_user_id',
            'trading_platform',
            'product_category',
            'report_instruments',
            'payment_gateway',
            'currency',
        );

        return view('templates.crm.admin.order.edit', $data_view);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $auth_user = $this->user;

        $check_order_auth = $order->checkRoleAccess($auth_user);
        $check_app_auth = Application::isMyApplication($order->application_id);
        if (!$check_app_auth || !$check_order_auth) {
            abort(403);
        }

        $rules = [
            'role_id' => 'required|exists:roles,id,deleted_at,NULL',
            'comment' => 'nullable|max:500',
            'order_type_id' => 'required',
        ];

        $this->validate(request(), $rules);

        $order['application_id'] = User::query()->where('id', $order['user_id'])->pluck('application_id')->first();
        $order['role_id'] = $request['role_id'];
        $order['order_type_id'] = $request['order_type_id'];
        $order['comment'] = $request['comment'];
        $order['status'] = $request['status'];
        $order['executed_by'] = $auth_user->id;
        $order->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('orders.index');
    }

    public function create(Request $request)
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function destroy(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        abort_if(!Application::isMyApplication($order->application_id), 403);

        $order->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $exportType = 'orders';

            if ($request->has('order')) {
                $order_type_id = $request->get('order');
                $g2p_card_request_id = OrderType::query()->where('key', 'g2p_card_request')->value('id');

                if ($order_type_id == $g2p_card_request_id) {
                    $exportType = 'g2p_card_requests';
                }
            }

            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: $exportType,
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Orders History'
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

    public function accountOrders(Request $request, $app_id)
    {
        $user = $this->user;

        $orders = Order::query()->where('application_id', $app_id)
            ->whereHas('application', function ($a) {
                $a->userApplications();
            })->with([
                'orderType:id,name,key',
                'application',
                'role:id,display_name',
                'executedBy',
                'mtAccount:id,login',
            ])->latest('id')->paginate();

        return view('templates.crm.admin.order.account-orders', compact('orders'));
    }
}
