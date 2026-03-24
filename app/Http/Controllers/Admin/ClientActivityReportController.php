<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MTSync\Real\MT4Trade;
use App\Models\MTSync\Real\MT5Deal;
use App\Models\MTSync\Real\MTRealAccount;
use App\Models\RegulationEntity;
use Illuminate\Http\Request;
use Throwable;

class ClientActivityReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $date = null;

        if ($request->has('equity_date') && is_valid_date($request->get('equity_date'))) {
            $date = $request->get('equity_date');
        }

        $applications = Application::query()
            ->userApplications()
            ->hasRealOrAgent();

        if ($request->has('active_only')) {
            $applications->active();
        }

        if ($request->has('inactive_only')) {
            $applications->inActive();
        }

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $applications->whereHas('mainUser', function ($query) use ($name_selected) {
                $query->name($name_selected);
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $applications->identifierId($application_id);
        }

        if ($request->has('email')) {
            $applications->email($request->get('email'));
        }

        if ($request->has('country')) {
            $applications->whereHas('mainUser', function ($query) use ($request) {
                $query->where('country_id', $request->get('country'));
            });
        }

        if ($request->has('regulation_entity')) {
            $entity = $request->get('regulation_entity');
            $applications->whereHas('affiliateWebsite', function ($query) use ($entity) {
                $query->where('regulation_entity_id', $entity);
            });
        }

        if ($request->has('regulation_entity')) {
            $entity = $request->get('regulation_entity');
            $applications->whereHas('affiliateWebsite', function ($query) use ($entity) {
                $query->where('regulation_entity_id', $entity);
            });
        }

        if ($request->filled('trade_date_from') || $request->filled('trade_date_to')) {
            $tradeDateFrom = $request->get('trade_date_from');
            $tradeDateTo = $request->get('trade_date_to') ? $request->get('trade_date_to').' 23:59:59' : null;

            // Filter at the MT DB level using HAVING — only accounts whose last trade
            // falls in range are returned, so no large data loads into PHP.
            $mt4Query = MT4Trade::query()
                ->whereIn('action', [0, 1])
                ->selectRaw('account_id')
                ->groupBy('account_id');

            if ($tradeDateFrom) {
                $mt4Query->havingRaw('MAX(close_time) >= ?', [$tradeDateFrom]);
            }
            if ($tradeDateTo) {
                $mt4Query->havingRaw('MAX(close_time) <= ?', [$tradeDateTo]);
            }

            $mt5Query = MT5Deal::query()
                ->whereIn('action', [0, 1])
                ->selectRaw('account_id')
                ->groupBy('account_id');

            if ($tradeDateFrom) {
                $mt5Query->havingRaw('MAX(time) >= ?', [$tradeDateFrom]);
            }
            if ($tradeDateTo) {
                $mt5Query->havingRaw('MAX(time) <= ?', [$tradeDateTo]);
            }

            $matchedRealAccountIds = $mt4Query->pluck('account_id')
                ->merge($mt5Query->pluck('account_id'))
                ->unique();

            if ($matchedRealAccountIds->isEmpty()) {
                $applications->whereRaw('1 = 0');
            } else {
                $mtAccountIds = MTRealAccount::query()
                    ->whereIn('id', $matchedRealAccountIds)
                    ->whereNotNull('mt_account_id')
                    ->pluck('mt_account_id');

                $filteredAppIds = MtAccount::withTrashed()
                    ->whereIn('id', $mtAccountIds)
                    ->pluck('application_id')
                    ->unique()
                    ->toArray();

                $applications->whereIn('id', $filteredAppIds);
            }
        }

        if ($export) {
            return $applications->latest('id');
        }

        $applications->with([
            'affiliateWebsite.regulationEntity:id,name',
            'mainUser.application.appType',
            'mainUser.country:id,name',
            'mainUser.userCitizenship',
            'mainAppWallet.currency:id,code',
            'appMtWallet.metaTraderRealAccount',
            'appMtWallet.mtGroup.currency:id,code',
            'applicationClassification.classificationOption:id,display_name',
            'latestLogin' => function ($l) {
                $l->select('user_login_logs.id', 'user_login_logs.application_id', 'user_login_logs.created_at');
            },
            'realWithWalletMtAccounts.mtGroup.currency:id,code',
            'realWithWalletMtAccounts.mtGroup.tradingPlatform:id,name',
            'realWithWalletMtAccounts.mtGroup.mtGroupAllocation:id,name',
            'mtAccount.metaTraderRealAccount.lastMt4TradedTrade',
            'mtAccount.metaTraderRealAccount.lastMt5TradedDeal',
            'mtAccount.mtGroup',
            'realWithWalletMtAccounts.metaTraderRealAccount' => function ($query) use ($date) {
                if ($date) {
                    $query->with([
                        'mt5Daily' => function ($q) use ($date) {
                            $q->whereDate('time', $date);
                        },
                        'mt4Daily' => function ($q) use ($date) {
                            $q->whereDate('time', $date);
                        },
                    ]);
                }
            },
            'disabledApplication' => function ($d) {
                $d->select('id', 'application_id');
            },
            'suspendedApplication' => function ($s) {
                $s->select('id', 'application_id');
            },
            'archivedApplication' => function ($a) {
                $a->select('id', 'application_id');
            },

        ])->latest('id');

        $applications = $applications->paginate();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $regulation_entities = RegulationEntity::getRegulationEntities();

        return view('templates.crm.admin.report_analytic.client_activity', compact(
            'request',
            'countries',
            'applications',
            'regulation_entities',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'client_activity_report',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Client Activity Report'
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Throwable $e) {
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
