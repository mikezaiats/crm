<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateLinkKeyword;
use App\Models\Application;
use App\Models\MtGroup;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MtGroupApplicationController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $applications = AffiliateLinkKeyword::query()
            ->when($request->app_id, function ($q) use ($request) {
                $q->applicationId($request->app_id);
            })
            ->when($request->keyword, function ($q) use ($request) {
                $q->keyword($request->keyword);
            })
            ->when($request->name, function ($q) use ($request) {
                $q->username($request->name);
            })
            ->when($request->mt_group, function ($q) use ($request) {
                $q->mtGroup($request->mt_group);
            })
            ->with([
                'mtGroup:id,name',
                'application.mainUser'
            ])
        ->latest('id')
        ->paginate();

        return view('templates.crm.admin.mt_group_applications.index', compact('applications', 'request'));
    }

    public function create()
    {
        $applications = Application::query()->userApplications()->active()
            ->whereHas('user.role', function ($r) {
                $r->whereIn('name', array_merge(Role::$sales_roles, Role::$agent_roles));
            })
            ->with([
                'mainUser'
            ])
            ->get();

        $mtGroups = MtGroup::query()->active()
            ->where('account_type', 'real')
            ->pluck('name', 'id')
            ->toArray();

        return view('templates.crm.admin.mt_group_applications.create', compact('applications', 'mtGroups'));
    }

    public function store(Request $request)
    {
        $applications = $this->validate(request(), [
            'application_id' => [
                'required',
                'max:191',
                'exists:applications,id,deleted_at,NULL',
            ],
            'group_id' => [
                'nullable',
                'max:191',
                'exists:mt_groups,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($request) {
                    return $request->keyword === null;
                }),
            ],
            'keyword' => [
                'nullable',
                'max:191',
                'unique:affiliate_link_keywords,keyword,NULL,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($request) {
                    return $request->group_id === null;
                }),
            ],
        ]);

        AffiliateLinkKeyword::query()->create([
            'application_id' => $applications['application_id'],
            'group_id' => $applications['group_id'] ?? null,
            'keyword' => $applications['keyword'] ?? null,
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-group-applications.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_group_application')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $affiliate_app = AffiliateLinkKeyword::with([
            'application.mainUser'
        ])->findOrFail($id);

        $mtGroups = MtGroup::query()->active()
            ->where('account_type', 'real')
            ->pluck('name', 'id')
            ->toArray();

        return view('templates.crm.admin.mt_group_applications.edit', compact('affiliate_app', 'mtGroups', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $affiliate_app = AffiliateLinkKeyword::findOrFail($id);

        $applications = $this->validate(request(), [
            'group_id' => [
                'nullable',
                'max:191',
                'exists:mt_groups,id,deleted_at,NULL',
                Rule::requiredIf(function () use ($request) {
                    return $request->keyword === null;
                }),
            ],
            'keyword' => [
                'nullable',
                'max:191',
                'unique:affiliate_link_keywords,keyword,'.$id.',id,deleted_at,NULL',
                Rule::requiredIf(function () use ($request) {
                    return $request->group_id === null;
                }),
            ],
        ]);

        $affiliate_app->group_id = $applications['group_id'] ?? null;
        $affiliate_app->keyword = $applications['keyword'] ?? null;
        $affiliate_app->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('mt-group-applications.index');
    }

    public function destroy(Request $request, $id)
    {
        $affiliateApp = AffiliateLinkKeyword::findOrFail($id);

        $affiliateApp->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
