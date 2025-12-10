<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\RegulationEntity;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;

class PortalLoginsReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $user = $this->user;

        $app_roles = Role::query()->whereIn('id', Role::authorizedRoles($user))->pluck('display_name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $regulation_entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $login_report = Application::query();

        $login_report->userApplications();

        if ($request->has('app_id')) {
            $login_report->identifierId($request->get('app_id'));
        }

        if ($request->has('user')) {
            $name = $request->get('user');
            $login_report->whereHas('user', function ($u) use ($name) {
                $u->name($name);
            })->orWhereHas('company', function ($c) use ($name) {
                $c->name($name);
            });
        }

        if ($request->has('regulation_entity')) {
            $regulation_entity = $request->get('regulation_entity');
            $login_report->whereHas('affiliateWebsite', function ($f) use ($regulation_entity) {
                $f->whereHas('regulationEntity', function ($e) use ($regulation_entity) {
                    $e->where('id', $regulation_entity);
                });
            });
        }

        if ($request->has('app_role')) {
            $app_role = $request->get('app_role');
            $login_report->appRole($app_role);
        }

        if ($request->has('country')) {
            $country = $request->get('country');
            $login_report->country($country);
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $from_date = $request->get('from_date');
            $login_report->whereHas('userLoginLog', function ($u) use ($from_date) {
                $u->whereDate('created_at', '>=', $from_date);
            });
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $to_date = $request->get('to_date');
            $login_report->whereHas('userLoginLog', function ($u) use ($to_date) {
                $u->whereDate('created_at', '<=', $to_date);
            });
        }

        if ($request->has('sort_by')) {
            $order = $request->get('sort_by');
            $login_report->orderBy('user_login_log_count', $order);
        }

        $login_report = $login_report->with([
            'affiliateWebsite.regulationEntity',
            'mainUser.role:id,display_name',
            'mainUser.country:id,name',
            'mainUser.application',
            'latestLogin',
        ])->withCount([
            'userLoginLog' => function ($c) use ($request) {
                $c->when($request->has('from_date') || $request->has('to_date'), function ($q) use ($request) {
                    if ($request->has('from_date')) {
                        $q->whereDate('created_at', '>=', $request->get('from_date'));
                    }
                    if ($request->has('to_date')) {
                        $q->whereDate('created_at', '<=', $request->get('to_date'));
                    }
                });
            }
        ]);

        $login_report->latest('id');

        if ($export) {
            return $login_report;
        }

        $login_report = $login_report->paginate();

        return view('templates.crm.admin.report_analytic.portal_login', compact(
            'login_report',
            'request',
            'app_roles',
            'regulation_entities',
            'countries'
        ));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'portal_logins',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Portal Login Report'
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
