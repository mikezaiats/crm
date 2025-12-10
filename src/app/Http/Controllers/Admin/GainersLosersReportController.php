<?php

namespace App\Http\Controllers\Admin;

use App\Models\MTSync\Real\MTRealAccount;
use Exception;
use App\Models\Role;
use App\Models\MtGroup;
use App\Models\Currency;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Query\Builder;
use Psr\Container\NotFoundExceptionInterface;
use Psr\Container\ContainerExceptionInterface;
use Illuminate\Contracts\Foundation\Application;

class GainersLosersReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    /**
     * @param  Request  $request
     * @param  int  $export
     * @return array|Application|Builder|mixed
     */
    public function index(Request $request, int $export = 0)
    {
        $platform = null;

        $mt_login_arr = $mt_positions_obj = $mt_positions_list = [];

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $currencies = Currency::query()->pluck('code', 'id')->toArray();

        $trading_platform_selected = $request->get('trading_platform');

        $login_selected = $request->get('login');

        $user = $this->user;

        $role = $user->role->name;

        $application_id = $user->application_id;

        // check if there is a filtered data / selected login
        if (($trading_platform_selected && array_key_exists($trading_platform_selected, $trading_platforms)) || $login_selected) {
            $platform = TradingPlatform::query()->where('id', $trading_platform_selected)->pluck('name')->first();

            $mt_accounts_list = MtAccount::query();

            $mt_accounts_list->whereHas('application', function ($a) {
                $a->userApplications();
            });

            // to get only real accounts
            $mt_accounts_list->whereHas('mtGroup', function ($q) {
                $q->whereIn('account_type', ['real']);
            });

            // get data related to platform
            $mt_accounts_list->whereHas('mtGroup', function ($g) use ($trading_platform_selected) {
                $g->where('trading_platform_id', $trading_platform_selected);
            });

            // specific login
            if (!empty($login_selected)) {
                $mt_accounts_list->where('login', $login_selected);
            }

            // specific group
            $mt_group_selected = $request->get('mt_group');
            if (!empty($mt_group_selected)) {
                $mt_accounts_list->whereHas('mtGroup', function ($m) use ($mt_group_selected) {
                    $m->where('id', $mt_group_selected);
                });
            }
            // specific currency
            $mt_currency_selected = $request->get('currency');
            if (!empty($mt_currency_selected)) {
                $mt_accounts_list->whereHas('mtGroup', function ($m) use ($mt_currency_selected) {
                    $m->whereHas('currency', function ($c) use ($mt_currency_selected) {
                        $c->where('id', $mt_currency_selected);
                    });
                });
            }

            // specific user_name
            $mt_user_name_selected = $request->get('user_name');
            if (!empty($mt_user_name_selected)) {
                $mt_accounts_list->whereHas('application', function ($m) use ($mt_user_name_selected) {
                    $m->whereHas('user', function ($a) use ($mt_user_name_selected) {
                        $a->name($mt_user_name_selected);
                    });
                });
            }

            $mt_accounts_list = $mt_accounts_list->pluck('login')->toArray();

            $sort_by = $request->get('sort_by');

            $mt_positions_obj = MTRealAccount::query()
                ->with([
                    'mtAccount.mtGroup.currency',
                    'mtAccount.application.mainUser',
                ])
                ->whereIntegerInRaw('login', $mt_accounts_list);

            if ($sort_by) {
                $mt_positions_obj->orderByRaw("profit $sort_by");
            }
            if ($export) {
                return $mt_positions_obj;
            }

            $mt_positions_list = $mt_positions_obj->latest()->paginate();
        }

        if (in_array($role, Role::$client_roles)) {
            $mt_groups = MtGroup::query()->whereHas('mtAccount', function ($m) use ($application_id) {
                $m->where('application_id', $application_id);
            })->whereNotNull('mt_account_id')->pluck('name', 'id')->toArray();
        } elseif (in_array($role, Role::$account_manager_roles)) {
            $mt_groups = MtGroup::query()->whereHas('mtAccount', function ($m) use ($application_id) {
                $m->whereHas('application', function ($a) use ($application_id) {
                    $a->whereHas('appRelation', function ($p) use ($application_id) {
                        $p->where('parent_app_id', $application_id)
                            ->orWhere('follower_app_id', $application_id)
                            ->orWhere('closer_app_id', $application_id);
                    });
                });
            })->orWhereNull('mt_account_id')->pluck('name', 'id')->toArray();
        } else {
            $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();
        }

        return view('templates.crm.admin.report_analytic.gainers_loser', compact(
            'request',
            'platform',
            'trading_platforms',
            'mt_positions_list',
            'mt_groups',
            'currencies',
        ));
    }

    /**
     * @param  Request  $request
     * @return RedirectResponse
     *
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function export(Request $request): RedirectResponse
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'gainers_losers',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Gainers & Losers Report'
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
}
