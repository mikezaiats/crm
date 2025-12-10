<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\IngotHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\RegulationEntity;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;

class ReferralReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $countries = Country::getCountries(true)->pluck('name', 'id')->toArray();

        $app_roles = Role::query()->whereIn('id', Role::authorizedRoles($user))->pluck('display_name', 'id')->toArray();

        $regulation_entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $account_managers = Application::getActiveAccountManagersArray();

        $referral_report = Application::query();

        $referral_report->userApplications();

        $referral_report->whereHas('user', function ($u) {
            $u->whereHas('role', function ($r) {
                $r->whereNotIn('name', ['client']);
            });
        });

        if ($request->has('user')) {
            $name = $request->get('user');
            $referral_report->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            });
        }

        if ($request->has('app_role')) {
            $app_role = $request->get('app_role');
            $referral_report->appRole($app_role);
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $referral_report->country($country);
        }

        if ($request->has('account_manager')) {
            $account_managers_ids = IngotHelper::checkAccountManagerFilter($request->get('account_manager'));

            $referral_report->whereHas('appRelation', function ($c) use ($account_managers_ids) {
                $c->whereIn('parent_app_id', $account_managers_ids)
                    ->orWhereIn('follower_app_id', $account_managers_ids)
                    ->orWhereIn('closer_app_id', $account_managers_ids);
            });
        }

        if ($request->has('regulation_entity')) {
            $regulation_entity = $request->get('regulation_entity');
            $referral_report->whereHas('affiliateWebsite', function ($f) use ($regulation_entity) {
                $f->whereHas('regulationEntity', function ($e) use ($regulation_entity) {
                    $e->where('id', $regulation_entity);
                });
            });
        }

        if ($request->has('sort_by')) {
            $order = $request->get('sort_by');
            $referral_report->orderBy('parent_deal_app_relation_count', $order);
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $from_date = $request->get('from_date');
            $referral_report->whereDate('created_at', '>=', $from_date);
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $to_date = $request->get('to_date');
            $referral_report->whereDate('created_at', '<=', $to_date);
        }

        $referral_report = $referral_report->with([
            'appType',
            'mainUser.country',
            'mainUser.application.appType',
            'appRelation.followerApplication.mainUser',
            'appRelation.closerApplication.mainUser',
        ])->withCount([
            'parentDealAppRelation',
            'parentDealAppRelation as total_individual_count' => function ($q) {
                $q->whereHas('childApplication', function ($p) {
                    $p->whereHas('appType', function ($t) {
                        $t->name('individual');
                    });
                });
            },
            'parentDealAppRelation as total_demo_count' => function ($q) {
                $q->whereHas('childApplication', function ($p) {
                    $p->whereHas('appType', function ($t) {
                        $t->name('demo');
                    });
                });
            },
            'parentDealAppRelation as total_corporate_count' => function ($q) {
                $q->whereHas('childApplication', function ($p) {
                    $p->whereHas('appType', function ($t) {
                        $t->name('corporate');
                    });
                });
            },
            'parentDealAppRelation as total_agent_count' => function ($q) {
                $q->whereHas('childApplication', function ($p) {
                    $p->whereHas('appType', function ($t) {
                        $t->name('agent');
                    });
                });
            },
        ]);

        $referral_report = $referral_report->latest('id');

        if ($export) {
            return $referral_report;
        }

        $referral_report = $referral_report->paginate();

        return view(
            'templates.crm.admin.report_analytic.referral_report',
            compact(
                'referral_report',
                'request',
                'countries',
                'app_roles',
                'regulation_entities',
                'account_managers'
            )
        );
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'referrals',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Referral Report'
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
