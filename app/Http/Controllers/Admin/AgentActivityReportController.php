<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Helpers\SqlFunctions;
use App\Models\AppType;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Models\TradingPlatform;
use App\Jobs\ProcessDataExportJob;
use App\Models\MTSync\Real\MT5Deal;
use App\Http\Controllers\Controller;
use App\Models\MTSync\Real\MT4Trade;

class AgentActivityReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $prepared_data = [];

        $appId = $request->get('app_id');
        $username = $request->get('username');
        $email = $request->get('email');
        $login = $request->get('login');

        $query = Application::query()
            ->whereHas('appType', function ($query) {
                $query->whereIn('name', AppType::$partnerAppTypes);
            })
            ->with([
                'mainUser',
                'mtGroupShareds.mtGroup.mtAccounts.application.appRelation.parentApplication',
                'agentMtAccount.agentMtGroup.mtAccounts.application.appRelation.parentApplication',
            ])
            ->approved();

        $query->when($request->has('has_offers_only'), function ($q) {
            $q->where(function ($h) {
                $h->whereHas('mtGroupShareds.mtGroup')->orWhereHas('mtAccount.agentMtGroup');
            });
        });

        $query->when($request->has('from_app_date'), function ($q) use ($request) {
            $q->where('created_at', '>=', $request->from_app_date);
        });

        $query->when($request->has('to_app_date'), function ($q) use ($request) {
            $q->where('created_at', '<=', $request->to_app_date);
        });

        $query->when($appId, function ($q) use ($appId) {
            $q->where('id', $appId);
        });

        $query->when($username, function ($q) use ($username) {
            $q->whereHas('user', function ($u) use ($username) {
                $u->name($username);
            });
        });

        $query->when($email, function ($q) use ($email) {
            $q->whereHas('user', function ($u) use ($email) {
                $u->where('email', 'LIKE', "%$email%");
            });
        });

        $query->when($login, function ($q) use ($login) {
            $q->whereHas('mtAccount', function ($q) use ($login) {
                $q->where('login', 'like', '%' . $login . '%');
            });
        });

        $applications = $query->latest('id');

        if ($export) {
            return $query;
        }

        $applications = $query->paginate();

        $prepared_data = $this->prepareAgentActivityData($applications);

        $mt_groups = MtGroup::query()->whereNotNull('mt_account_id')->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.report_analytic.agent_activity', compact(
            'request',
            'applications',
            'prepared_data',
            'mt_groups',
        ));
    }

    public function prepareAgentActivityData($applications)
    {
        $prepared_data = [];

        foreach ($applications as $application) {
            if (count($application->mtGroupShareds)) {
                foreach ($application->mtGroupShareds as $groupSharedItem) {
                    $app_ids = $groupSharedItem->mtGroup->mtAccounts->pluck('application_id');

                    $mtAccounts = MtAccount::query()->whereHas('application.appRelation.parentApplication', function ($parentApp) use ($application) {
                        $parentApp->where('id', $application->id);
                    })->whereIntegerInRaw('application_id', function ($query) use ($groupSharedItem) {
                        $query->from('mt_accounts')
                            ->select('application_id')
                            ->join('mt_groups', 'mt_groups.id', '=', 'mt_accounts.mt_group_id')
                            ->where('mt_groups.id', $groupSharedItem->mt_group_id)
                            ->whereNull('mt_accounts.deleted_at');
                    })
                    ->where('mt_group_id', $groupSharedItem->mt_group_id)
                    ->pluck('login')
                    ->toArray();

                    if ($mtAccounts) {
                        $data = $this->getDate($groupSharedItem->mtGroup->trading_platform_id, $mtAccounts);

                        $apps_count = MtAccount::query()
                            ->whereHas('application.appRelation.parentApplication', function ($parentApp) use ($application) {
                                $parentApp->where('id', $application->id);
                            })
                            ->whereIntegerInRaw('application_id', $app_ids)
                            ->distinct('application_id')
                            ->count();

                        $prepared_data[$application->id]['group'][$groupSharedItem->id]['registered_apps'] = $apps_count ?? 0;
                        $prepared_data[$application->id]['group'][$groupSharedItem->id]['registered_mt'] = count($mtAccounts) ?? 0;
                        $prepared_data[$application->id]['group'][$groupSharedItem->id]['traded_lots'] = $data['total_traded_lots'] ?? 0;
                        $prepared_data[$application->id]['group'][$groupSharedItem->id]['last_traded_date'] = $data['last_traded_date'] ?? null ;
                    }
                }
            } else {
                foreach ($application->agentMtAccount as $mtAccount) {
                    if ($mtAccount->agentMtGroup) {
                        $mtAccounts = $mtAccount->agentMtGroup->mtAccounts()->pluck('login')->toArray();
                        $platform = $mtAccount->agentMtGroup->trading_platform_id;
                        if ($mtAccounts) {
                            $data = $this->getDate($platform, $mtAccounts);
                            $prepared_data[$application->id]['account'][$mtAccount->id]['traded_lots'] = $data['total_traded_lots'] ?? 0;
                            $prepared_data[$application->id]['account'][$mtAccount->id]['last_traded_date'] = $data['last_traded_date'] ?? null ;
                        }
                    }
                }
            }
        }

        return $prepared_data;
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'agent_activities',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Agent Activity Report',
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

    public function getDate($platform, $mtAccounts)
    {
        if ($platform == TradingPlatform::$MT4_PLATFORM) {
            $sql = SqlFunctions::for(MT4Trade::class);
            $volume = $sql->toNumeric('volume');
            $tradeData = MT4Trade::query()
                ->selectRaw("SUM({$volume}) as total_traded_lots, GREATEST(MAX(COALESCE(open_time, close_time)), MAX(COALESCE(close_time, open_time))) as max_date")
                ->where('symbol', '!=', '')
                ->whereIn('action', [0, 1, 3, 4, 5])
                ->whereIntegerInRaw('login', $mtAccounts)
                ->first();

            $total_traded_lots = $tradeData->total_traded_lots ?? 0;
            $last_traded_date = $tradeData->max_date ?? null;
        } else {
            $sql = SqlFunctions::for(MT5Deal::class);
            $volume = $sql->toNumeric('volume');
            $dealData = MT5Deal::query()
                ->selectRaw("SUM({$volume}) as total_traded_lots, MAX(COALESCE(CASE WHEN action IN (0, 1) THEN time ELSE NULL END, 0)) as max_time")
                ->where('symbol', '!=', '')
                ->whereIn('action', [0, 1])
                ->whereIntegerInRaw('login', $mtAccounts)
                ->first();

            $total_traded_lots = $dealData->total_traded_lots ?? 0;
            $last_traded_date = $dealData->max_time ? date('Y-m-d H:i:s', strtotime($dealData->max_time)) : null;
        }

        return [
            'total_traded_lots' => $total_traded_lots,
            'last_traded_date' => $last_traded_date,
        ];
    }
}
