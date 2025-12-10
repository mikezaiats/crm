<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\ProcessDataExportJob;
use Exception;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\Application;
use App\Models\AppRelation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\AppAvailableGroup;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;

class AppAvailableGroupController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = false)
    {
        $groups = AppAvailableGroup::query();

        $groups->whereHas('application', function ($a) {
            $a->userApplications();
        });

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $groups->whereHas('application', function ($q) use ($name_selected) {
                $q->whereHas('user', function ($u) use ($name_selected) {
                    $u->name($name_selected);
                });
            });
        }

        if ($request->has('referral')) {
            $groups->whereHas('application.appRelation.parentApplication.mainUser', function ($u) use ($request) {
                $u->name($request->get('referral'));
            });
        }

        if ($request->has('group')) {
            $groups->groupName($request->get('group'));
        }

        if ($request->has('group_id')) {
            $groups->groupId($request->get('group_id'));
        }

        $groups = $groups->latest('id')
        ->with([
            'mtGroup:id,name',
            'application.mainUser',
            'application.appRelation.parentApplication.mainUser',
        ]);

        if ($export) {
            return $groups;
        }

        $groups = $groups->paginate();

        return view('templates.crm.admin.app_available_group.index', compact('groups', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_available_groups',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'App Available Groups'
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

    public function create(Request $request)
    {
        $selected_app_id = $request->get('app_id');

        $applications = Application::getAllUsers($selected_app_id)->get();

        $mt_groups = MtGroup::query()->where('account_type', 'real')->with(['tradingPlatform', 'currency', 'mtAccount'])->get();

        $referrel = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.app_available_group.create', compact('applications', 'mt_groups', 'referrel', 'selected_app_id'));
    }

    public function store(Request $request)
    {
        $application_ids = Application::activeAppIds();

        $mt_group_ids = MtGroup::query()->where('account_type', 'real')->pluck('id')->toArray();

        $mt_group_id = $request->get('mt_group_id');
        $application_id = $request->get('application_id');

        $mt_group = $this->validate(request(), [
            'application_id' => 'required|numeric|in:' . implode(',', (array) $application_ids),
            'mt_group_id' => [
                'required',
                'numeric',
                'in:' . implode(',', (array) $mt_group_ids),
                Rule::unique('app_available_groups')->where(function ($q) use ($mt_group_id, $application_id) {
                    return $q
                        ->where('mt_group_id', $mt_group_id)
                        ->where('application_id', $application_id)
                        ->whereNull('deleted_at');
                }),
            ],
            'apply_to_no_av_groups' => 'nullable|boolean',
        ]);

        unset($mt_group['apply_to_no_av_groups']);

        AppAvailableGroup::query()->updateOrCreate([
            'application_id' => $application_id,
            'mt_group_id' => $mt_group_id,
        ]);

        if ($request->apply_to_no_av_groups) {
            $agent_app_id = AppRelation::query()->where('child_app_id', $application_id)->pluck('parent_app_id')->first();
            if ($agent_app_id) {
                $not_assigned_apps = Application::query()
                    ->whereDoesntHave('appAvailableGroups', function ($q) use ($mt_group_id) {
                        $q->where('mt_group_id', $mt_group_id);
                    })
                    ->whereHas('appRelation', function ($a) use ($agent_app_id) {
                        $a->where('parent_app_id', $agent_app_id);
                    })
                    ->get();

                foreach ($not_assigned_apps as $app) {
                    AppAvailableGroup::query()->updateOrCreate([
                        'application_id' => $app->id,
                        'mt_group_id' => $mt_group_id,
                    ]);
                }
            }
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrel ? redirect()->to($request->referrel) : redirect()->route('app-available-groups.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_available_group')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mt_av_group = AppAvailableGroup::with('application.mainUser')->findOrFail($id);

        abort_if(!Application::isMyApplication($mt_av_group->application_id), 403);

        $applications = Application::geActiveClientApplications()->where('application_id', $mt_av_group->application_id)->first();

        $mt_groups = MtGroup::query()->where('account_type', 'real')->with(['tradingPlatform', 'currency', 'mtAccount'])->get();

        $referrel = AppServiceProvider::getRefererUrl(request());

        $selected_app_id = request('app_id');

        return view('templates.crm.admin.app_available_group.edit', compact('mt_av_group', 'applications', 'mt_groups', 'readonly', 'referrel', 'selected_app_id'));
    }

    public function update(Request $request, $id)
    {
        $mt_account = AppAvailableGroup::with(['application.appRelation.parentApplication'])->findOrFail($id);

        abort_if(!Application::isMyApplication($mt_account->application_id), 403);

        $mt_group_ids = MtGroup::query()->where('account_type', 'real')->pluck('id')->toArray();

        $mt_group_id = $request->get('mt_group_id');

        $application_id = $mt_account->application_id;

        $this->validate(request(), [
            'mt_group_id' => [
                'required',
                'numeric',
                'in:' . implode(',', (array) $mt_group_ids),
                Rule::unique('app_available_groups')->where(function ($q) use ($id, $mt_group_id, $application_id) {
                    return $q
                        ->where('id', '!=', $id)
                        ->where('mt_group_id', $mt_group_id)
                        ->where('application_id', $application_id)
                        ->whereNull('deleted_at');
                }),
            ],
            'apply_to_no_av_groups' => 'nullable|boolean',
        ]);

        $mt_account->mt_group_id = $request->get('mt_group_id');
        $mt_account->save();

        if ($request->apply_to_no_av_groups) {
            $agent_app_id = AppRelation::query()->where('child_app_id', $application_id)->pluck('parent_app_id')->first();
            if ($agent_app_id) {
                $not_assigned_apps = Application::query()
                    ->whereDoesntHave('appAvailableGroups', function ($q) use ($mt_group_id) {
                        $q->where('mt_group_id', $mt_group_id);
                    })
                    ->whereHas('appRelation', function ($a) use ($agent_app_id) {
                        $a->where('parent_app_id', $agent_app_id);
                    })
                    ->get();

                foreach ($not_assigned_apps as $app) {
                    AppAvailableGroup::query()->updateOrCreate([
                        'application_id' => $app->id,
                        'mt_group_id' => $mt_group_id,
                    ]);
                }
            }
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrel ? redirect()->to($request->referrel) : redirect()->route('app-available-groups.index');
    }

    public function destroy(Request $request, $id)
    {
        $group = AppAvailableGroup::findOrFail($id);

        abort_if(!Application::isMyApplication($group->application_id), 403);

        $group->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
