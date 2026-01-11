<?php

namespace App\Http\Controllers\Admin;

use App\MetaTrader\MetaTrader5;
use App\Models\MtAccount;
use Exception;
use App\Models\Country;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\WatchList;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Models\RegulationEntity;
use App\Models\MtGroupAllocation;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;
use App\Models\ClassificationOption;
use App\Models\MTSync\Real\MTRealAccount;

class EquityReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;
        $date = null;

        $applications = Application::query()
            ->userApplications()
            ->hasRealOrAgent();

        if ($request->has('active_only')) {
            $applications->active();
        }

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $applications->whereHas('mainUser', function ($query) use ($name_selected) {
                $query->name($name_selected);
            });
        }

        if ($request->has('login')) {
            $applications->whereHas('mtAccount', function ($query) use ($request) {
                $query->where('login', $request->get('login'));
            });
        }

        if ($request->has('trading_platform')) {
            $applications->whereRelation('mtAccount.mtGroup', 'trading_platform_id', $request->get('trading_platform'));
        }

        if ($request->has('mt_group')) {
            $applications->whereHas('mtAccount', function ($query) use ($request) {
                $query->where('mt_group_id', $request->get('mt_group'));
            });
        }

        if ($request->has('allocation')) {
            $applications->whereHas('mtAccount.mtGroup', function ($query) use ($request) {
                $query->where('mt_group_allocation_id', $request->get('allocation'));
            });
        }

        if ($request->has('country')) {
            $applications->whereHas('mainUser', function ($query) use ($request) {
                $query->where('country_id', $request->get('country'));
            });
        }

        $currency_selected = $request->get('currency');
        if (!empty($currency_selected)) {
            $applications->whereHas('mtAccount.mtGroup.currency', function ($query) use ($currency_selected) {
                $query->where('code', $currency_selected);
            });
        }

        $city_selected = $request->get('city');
        if (!empty($city_selected)) {
            $applications->whereHas('mainUser', function ($query) use ($city_selected) {
                $query->where('city', 'like', "%$city_selected%");
            });
        }

        $watch_list_selected = $request->get('watch_list');
        if (!empty($watch_list_selected)) {
            $applications->whereRelation('mtAccount.watchListMtAccounts', 'watch_list_id', $watch_list_selected);
        }

        $payment_gateway_selected = $request->get('payment_gateway');
        if ($payment_gateway_selected) {
            $applications->whereHas('transaction', function ($query) use ($payment_gateway_selected) {
                $query->whereIn('source', $payment_gateway_selected);
            });
        }

        if ($request->has('account_type')) {
            $client_type = $request->get('account_type');
            $applications->whereHas('applicationClassification', function ($query) use ($client_type) {
                $query->where('classification_option_id', $client_type);
            });
        }

        if ($request->has('regulation_entity')) {
            $entity = $request->get('regulation_entity');
            $applications->whereHas('affiliateWebsite', function ($query) use ($entity) {
                $query->where('regulation_entity_id', $entity);
            });
        }

        if ($request->has('application_id')) {
            $application_id = $request->get('application_id');
            $applications->identifierId($application_id);
        }

        if ($request->has('email')) {
            $applications->email($request->get('email'));
        }

        if ($request->has('has_withdrawal')) {
            $applications->hasWithdrawn();
        }

        if ($request->has('has_deposited')) {
            $applications->hasDeposit();
        }

        if ($request->has('from_app_date') && is_valid_date($request->get('from_app_date'))) {
            $applications->whereDate('created_at', '>=', $request->get('from_app_date'));
        }

        if ($request->has('to_app_date') && is_valid_date($request->get('to_app_date'))) {
            $applications->whereDate('created_at', '<=', $request->get('to_app_date'));
        }

        if ($request->has('equity_date')
            && is_valid_date($request->get('equity_date'))) {
            $date = $request->get('equity_date');
            $applications->whereHas('mtAccount', function ($account) use ($date) {
                $account->whereDate('created_at', '<=', $date);
            });
        } else {
            $has_credit_selected = $request->get('has_credit');
            $has_equity_selected = $request->get('has_equity');
            if ($has_credit_selected || $has_equity_selected) {
                $mtAccountIds = MTRealAccount::query()->toBase();
                if ($has_credit_selected) {
                    $mtAccountIds->where('credit', '>', 0);
                }
                if ($has_equity_selected) {
                    $mtAccountIds->where('equity', '>', 0);
                }
                $mtAccountIds = $mtAccountIds->pluck('mt_account_id')->toArray();

                $applications->whereHas('mtAccount', function ($m) use ($mtAccountIds) {
                    $m->whereIntegerInRaw('id', $mtAccountIds);
                });
            }
        }

        $applications->with([
            'affiliateWebsite.regulationEntity:id,name',
            'mainUser.application.appType',
            'mainUser.country:id,name',
            'applicationClassification.classificationOption:id,display_name',
            'realWithWalletMtAccounts.mtGroup.currency:id,code',
            'realWithWalletMtAccounts.mtGroup.tradingPlatform:id,name',
            'realWithWalletMtAccounts.mtGroup.mtGroupAllocation:id,name',
            'realWithWalletMtAccounts.metaTraderRealAccount' => function ($query) use ($date) {
                if ($date) {
                    $query->with([
                        'mt5Daily' => function ($q) use ($date) {
                            $q->whereDate('time', $date);
                        },
                        'mt4Daily' => function ($q) use ($date) {
                            $q->whereDate('time', $date);
                        }
                    ]);
                }
            }
        ])->latest('id');

        if ($export) {
            return $applications;
        }

        $equitysummary = null ;
        if ($request->has('show_summary')) {
            $equitysummary = $this->getEquitySummary($request);
        }

        $applications = $applications->with([
            'disabledApplication' => function ($d) {
                $d->select('id', 'application_id');
            },
            'suspendedApplication' => function ($s) {
                $s->select('id', 'application_id');
            },
            'archivedApplication' => function ($a) {
                $a->select('id', 'application_id');
            },
        ])->paginate();

        $watch_lists = WatchList::query()->where('user_id', $user->id)->pluck('name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $allocation_names = MtGroupAllocation::query()->with('mtGroup')->pluck('name', 'id')->toArray();

        $classifications = ClassificationOption::getActiveClassificationOptions();

        $regulation_entities = RegulationEntity::getRegulationEntities();

        return view('templates.crm.admin.report_analytic.equity', compact(
            'request',
            'equitysummary',
            'applications',
            'watch_lists',
            'trading_platforms',
            'countries',
            'mt_groups',
            'allocation_names',
            'classifications',
            'regulation_entities',
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'equity_reports',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Equity Report',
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

    private function getEquitySummary(Request $request)
    {
        $loginAccounts = $equityDataList = $equitySummary = $exchangeRates = [];

        $symbols = implode(',', ['EURUSD', 'AUDUSD', 'GBPUSD', 'USDCHF', 'USDBHD', 'USDCNT']);

        $metaTrader = new MetaTrader5();
        $response = json_decode((string) $metaTrader->getTickPrice($symbols), true);

        if (!empty($response['status']) && $response['status'] === 'success') {
            foreach ($response['data'] as $symbol) {
                $exchangeRates[$symbol['Symbol']] = $symbol['Bid'];
            }
        }

        MtAccount::query()
            ->whereHas('application', fn ($q) => $q->userApplications()->hasRealOrAgent())
            ->whereHas('mtGroup', fn ($q) => $q->whereNotNull('mt_group_allocation_id'))
            ->when($request->filled('allocation'), function ($query) use ($request) {
                $query->whereHas('mtGroup', fn ($q) => $q->where('mt_group_allocation_id', $request->get('allocation')));
            })
            ->when($request->filled('trading_platform'), function ($query) use ($request) {
                $query->whereHas('mtGroup', fn ($q) => $q->where('trading_platform_id', $request->get('trading_platform')));
            })
            ->when($request->filled('mt_group'), function ($query) use ($request) {
                $query->where('mt_group_id', $request->get('mt_group'));
            })
            ->when($request->filled('currency'), function ($query) use ($request) {
                $query->whereHas('mtGroup.currency', fn ($q) => $q->where('code', $request->get('currency')));
            })
            ->with([
                'metaTraderRealAccount:id,mt_account_id,margin,free_margin,equity,balance,credit',
                'mtGroup.currency:id,code',
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.mtGroupAllocation:id,name',
            ])
            ->chunk(5000, function ($accounts) use (&$loginAccounts) {
                foreach ($accounts as $account) {
                    $realAccount = $account->metaTraderRealAccount;
                    if ($realAccount?->id) {
                        $platform = $account->mtGroup->tradingPlatform->name;
                        $loginAccounts[$platform][$realAccount->id] = [
                            'login' => $account->login,
                            'allocation' => $account->mtGroup->mtGroupAllocation->name ?? 'Not Allocated',
                            'currency' => $account->mtGroup->currency->code ?? 'USD',
                            'margin' => $realAccount->margin,
                            'free_margin' => $realAccount->free_margin,
                            'equity' => $realAccount->equity,
                            'balance' => $realAccount->balance,
                            'credit' => $realAccount->credit,
                        ];
                    }
                }
            });

        $counter = 0;

        foreach ($loginAccounts as $platform => $accounts) {
            $platformKey = strtolower($platform);

            foreach ($accounts as $account) {
                $equity = $account['equity'] ?? 0;
                $credit = $account['credit'] ?? 0;
                $currency = $account['currency'];
                $allocation = $account['allocation'];

                $equityDataList[$counter++] = [
                    'platform' => $platformKey,
                    'currency' => $currency,
                    'equity' => round($equity, 2),
                    'credit' => round($credit, 2),
                ];

                $summary = &$equitySummary[$platformKey];

                $summary['data'][$allocation][$currency]['equity'] ??= 0;
                $summary['data'][$allocation][$currency]['credit'] ??= 0;
                $summary['total']['equity'] ??= 0;
                $summary['total']['credit'] ??= 0;

                $summary['data'][$allocation][$currency]['equity'] += $equity;
                $summary['data'][$allocation][$currency]['credit'] += $credit;

                if ($currency !== 'USD') {
                    $pair = "{$currency}USD";
                    $function = null;

                    if (isset($exchangeRates[$pair])) {
                        $rate = $exchangeRates[$pair];
                        $function = 'multiply';
                    } elseif (isset($exchangeRates["USD{$currency}"])) {
                        $pair = "USD{$currency}";
                        $rate = $exchangeRates[$pair];
                        $function = 'divide';
                    }

                    if ($function && isset($rate)) {
                        $equity = $function === 'multiply' ? $equity * $rate : $equity / $rate;
                        $credit = $function === 'multiply' ? $credit * $rate : $credit / $rate;
                    }
                }

                $summary['total']['equity'] += $equity;
                $summary['total']['credit'] += $credit;
            }
        }

        return $equitySummary;
    }
}
