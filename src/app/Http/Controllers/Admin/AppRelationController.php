<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\NewAssignedUserJob;
use App\Models\Application;
use App\Models\AppRelation;
use App\Models\User;
use App\Providers\AppServiceProvider;
use Illuminate\Http\Request;
use App\Models\IngotAe\Registration as IngotAeRegistration;

class AppRelationController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $app_relations = AppRelation::query();

        if ($request->has('name')) {
            $name_selected = $request->get('name');
            $app_relations->whereHas('childApplication.user', function ($n) use ($name_selected) {
                $n->name($name_selected);
            });
        }

        if ($request->has('master_account')) {
            $master_account_selected = $request->get('master_account');
            $app_relations->whereHas('parentApplication.user', function ($n) use ($master_account_selected) {
                $n->name($master_account_selected);
            });
        }

        $app_relations->whereHas('childApplication', function ($r) {
            $r->userApplications();
        });

        $app_relations = $app_relations->latest('id')->with([
            'parentApplication.mainUser',
            'childApplication.mainUser',
        ])->paginate();

        return view('templates.crm.admin.app_relation.index', compact('app_relations', 'request'));
    }

    public function create(Request $request)
    {
        $param_child_id = $request->app_id;
        $selected_user = $application = null;
        if ($param_child_id) {
            $selected_user = User::query()->where('application_id', $param_child_id)->firstOrFail();
            $application = Application::findOrFail($param_child_id);
        }

        $available_apps = Application::getAllActiveApplications();
        $user_apps = clone $available_apps;

        $user_apps = $user_apps->hasReferralRelation()->get();
        $account_manager_apps = $available_apps->hasAccountManagerRelation()->get();

        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.app_relation.create', compact(
            'param_child_id',
            'selected_user',
            'referrer',
            'user_apps',
            'account_manager_apps'
        ));
    }

    public function store(Request $request)
    {
        $available_apps = Application::getAllActiveApplications();
        $user_apps = clone $available_apps;

        $app_ids = $user_apps->hasReferralRelation()->pluck('application_id')->toArray();
        $account_manager_app_ids = $available_apps->hasAccountManagerRelation()->pluck('application_id')->toArray();

        $this->validate(request(), [
            'child_app_id' => 'required|different:parent_app_id',
            'parent_app_id' => 'nullable|different:child_app_id|in:' . implode(',', (array) $app_ids),
            'closer_app_id' => 'nullable|in:' . implode(',', (array) $account_manager_app_ids),
            'follower_app_id' => 'nullable|in:' . implode(',', (array) $account_manager_app_ids),
        ]);

        $app_relation = AppRelation::query()->updateOrCreate([
            'child_app_id' => $request->child_app_id,
        ], [
            'parent_app_id' => $request->parent_app_id,
            'closer_app_id' => $request->closer_app_id,
            'follower_app_id' => $request->follower_app_id,
        ]);

        dispatch(new NewAssignedUserJob($app_relation, [
            $request->closer_app_id,
            $request->follower_app_id,
        ]))->onQueue(config('queue.connections.database.queue_notify'));

        $application = Application::find($request->child_app_id);

        IngotAeRegistration::createNewRegistration($application);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('app-relations.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_relation')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $app_relation = AppRelation::findOrFail($id);

        $selected_user = User::query()->where('application_id', $app_relation->child_app_id)->with(['role'])->firstOrFail();

        $available_apps = Application::getAllApplications();
        $user_apps = clone $available_apps;

        $user_apps = $user_apps
            ->hasReferralRelation()
            ->orWhere(function ($am) use ($app_relation) {
                $am->where('application_id', $app_relation->parent_app_id);
            })
        ->get();

        $account_manager_apps = $available_apps->hasAccountManagerRelation()
            ->orWhere(function ($am) use ($app_relation) {
                $am->whereIntegerInRaw('application_id', array_filter([$app_relation->closer_app_id, $app_relation->follower_app_id]));
            })
        ->get();

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.app_relation.edit', compact(
            'readonly',
            'selected_user',
            'app_relation',
            'referrer',
            'user_apps',
            'account_manager_apps'
        ));
    }

    public function update(Request $request, $id)
    {
        $app_relation = AppRelation::findOrFail($id);

        $old_closer_app_id = $app_relation->closer_app_id;
        $old_follower_app_id = $app_relation->follower_app_id;

        $available_apps = Application::getAllApplications();
        $user_apps = clone $available_apps;

        $app_ids = $user_apps
            ->hasReferralRelation()
            ->orWhere(function ($am) use ($app_relation) {
                $am->where('application_id', $app_relation->parent_app_id);
            })
            ->pluck('application_id')
            ->toArray();

        $account_manager_app_ids = $available_apps->hasAccountManagerRelation()
            ->orWhere(function ($am) use ($app_relation) {
                $am->whereIntegerInRaw('application_id', array_filter([$app_relation->closer_app_id, $app_relation->follower_app_id]));
            })
            ->pluck('application_id')
            ->toArray();

        $this->validate(request(), [
            'parent_app_id' => 'nullable|in:' . implode(',', (array) $app_ids),
            'closer_app_id' => 'nullable|in:' . implode(',', (array) $account_manager_app_ids),
            'follower_app_id' => 'nullable|in:' . implode(',', (array) $account_manager_app_ids),
            'comment' => 'required|max:250',
        ]);

        $app_relation->parent_app_id = $request->parent_app_id;

        $app_relation->comment = $request->comment;

        if ($request->exists('closer_app_id')) {
            $app_relation->closer_app_id = $request->closer_app_id;
        }

        if ($request->exists('follower_app_id')) {
            $app_relation->follower_app_id = $request->follower_app_id;
        }

        $app_relation->save();

        if (!$app_relation->parent_app_id && !$app_relation->closer_app_id && !$app_relation->follower_app_id) {
            $app_relation->delete();
        }

        if ($app_relation) {
            $receivers = [];

            if ($old_closer_app_id != $request->closer_app_id) {
                $receivers[] = $request->closer_app_id;
            }

            if ($old_follower_app_id != $request->follower_app_id) {
                $receivers[] = $request->follower_app_id;
            }

            dispatch(new NewAssignedUserJob($app_relation, $receivers))->onQueue(config('queue.connections.database.queue_notify'));

            IngotAeRegistration::createNewRegistration($app_relation->childApplication);
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->route('app-relations.index');
    }

    public function destroy(Request $request, $id)
    {
        $app_relation = AppRelation::findOrFail($id);

        abort_if(!Application::isMyApplication($app_relation->child_app_id), 403);

        $app_relation->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
