<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Jobs\ProcessDataExportJob;
use App\Models\MtAgentRestriction;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class MtAgentRestrictionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $mtAgentRestrictions = MtAgentRestriction::query();

        $mtAgentRestrictions->whereHas('application', function ($q) {
            $q->userApplications();
        });

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $mtAgentRestrictions->whereHas('application', function ($q) use ($name_selected) {
                $q->whereHas('user', function ($u) use ($name_selected) {
                    $u->name($name_selected);
                });
            });
        }

        if ($request->has('app_id')) {
            $app_id_selected = $request->get('app_id');
            $mtAgentRestrictions->whereHas('application', function ($q) use ($app_id_selected) {
                $q->identifierId($app_id_selected);
            });
        }

        $mtAgentRestrictions->with([
            'application.mainUser.country:id,name',
            'application.mainUser.userCitizenship:id,name',
            'application.affiliateWebsite.regulationEntity:id,name',
        ])->latest('id');

        if ($export) {
            $mtAgentRestrictions->with([
                'application.appRelation.closerApplication.mainUser',
                'application.appRelation.parentApplication.mainUser',
                'application.latestLogin' => function ($l) {
                    $l->select('user_login_logs.id', 'user_login_logs.application_id', 'user_login_logs.created_at');
                },
            ]);

            return $mtAgentRestrictions;
        }

        $mtAgentRestrictions = $mtAgentRestrictions->paginate();

        return view('templates.crm.admin.mt_agent_restriction.index', compact('request', 'mtAgentRestrictions'));
    }

    public function create()
    {
        $clientRestrictions = MtAgentRestriction::CLIENT_RESTRICTIONS;
        $clientPermissions = MtAgentRestriction::CLIENT_PERMISSIONS;
        $ibRestrictions = MtAgentRestriction::IB_RESTRICTIONS;
        $ibPermissions = MtAgentRestriction::IB_PERMISSIONS;

        return view('templates.crm.admin.mt_agent_restriction.create', compact(
            'clientRestrictions',
            'ibRestrictions',
            'clientPermissions',
            'ibPermissions',
        ));
    }

    public function store(Request $request)
    {
        $mtAgentRestriction = $this->validate(request(), [
            'application_id' => [
                'required',
                'exists:applications,id,deleted_at,NULL',
                'unique:mt_agent_settings,application_id,NULL,id,deleted_at,NULL',
            ],
            'restrictions' => 'nullable|array',
            'permissions' => 'nullable|array',
            'ib_restrictions' => 'nullable|array',
            'ib_permissions' => 'nullable|array',
        ]);

        $mtAgentRestriction['ib_restrictions'] ??= [];
        $mtAgentRestriction['ib_permissions'] ??= [];
        $mtAgentRestriction['restrictions'] ??= [];
        $mtAgentRestriction['permissions'] ??= [];

        MtAgentRestriction::query()->create($mtAgentRestriction);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('agent-settings.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_agent_restriction')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mtAgentRestriction = MtAgentRestriction::with([
            'application.mainUser',
        ])->findOrFail($id);

        abort_if(!Application::isMyApplication($mtAgentRestriction->application_id), 403);

        $clientRestrictions = MtAgentRestriction::CLIENT_RESTRICTIONS;
        $clientPermissions = MtAgentRestriction::CLIENT_PERMISSIONS;
        $ibRestrictions = MtAgentRestriction::IB_RESTRICTIONS;
        $ibPermissions = MtAgentRestriction::IB_PERMISSIONS;

        $selected_exception_app = [];
        $selected_exception_groups = [];

        if ($mtAgentRestriction->exception_app_ids) {
            $selected_exception_app = User::query()
                ->whereIntegerInRaw('application_id', $mtAgentRestriction->exception_app_ids)
                ->select([
                    'application_id',
                    DB::raw('CONCAT(first_name," ",last_name) as name'),
                ])
                ->pluck('name', 'application_id')
                ->toArray();
        }

        if ($mtAgentRestriction->exception_group_ids) {
            $selected_exception_groups = MtGroup::query()
                ->whereIntegerInRaw('id', $mtAgentRestriction->exception_group_ids)
                ->pluck('name', 'id')
                ->toArray();
        }

        return view('templates.crm.admin.mt_agent_restriction.edit', compact(
            'clientRestrictions',
            'ibRestrictions',
            'mtAgentRestriction',
            'readonly',
            'clientPermissions',
            'ibPermissions',
            'selected_exception_app',
            'selected_exception_groups'
        ));
    }

    public function update(Request $request, $id)
    {
        $mtAgentRestriction = MtAgentRestriction::findOrFail($id);

        abort_if(!Application::isMyApplication($mtAgentRestriction->application_id), 403);

        $this->validate(request(), [
            'restrictions' => 'nullable|array',
            'permissions' => 'nullable|array',
            'ib_restrictions' => 'nullable|array',
            'ib_permissions' => 'nullable|array',
            'exception_app_ids' => 'nullable|array',
            'exception_group_ids' => 'nullable|array',
        ]);

        $mtAgentRestriction->restrictions = $request['restrictions'] ?? [];
        $mtAgentRestriction->permissions = $request['permissions'] ?? [];
        $mtAgentRestriction->ib_restrictions = $request['ib_restrictions'] ?? [];
        $mtAgentRestriction->ib_permissions = $request['ib_permissions'] ?? [];
        $mtAgentRestriction->exception_app_ids = $request['exception_app_ids'] ?? [];
        $mtAgentRestriction->exception_group_ids = $request['exception_group_ids'] ?? [];
        $mtAgentRestriction->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $mtAgentRestriction = MtAgentRestriction::findOrFail($id);

        abort_if(!Application::isMyApplication($mtAgentRestriction->application_id), 403);

        $mtAgentRestriction->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_agent_restrictions',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Partner Restrictions',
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
