<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\AppType;
use App\Models\ErrorLog;
use App\Models\MtAccount;
use App\Models\MtGroup;
use App\Models\MtGroupShared;
use App\Models\TradingPlatform;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class MtGroupSharedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request, $export = 0)
    {
        $shared_groups = MtGroupShared::query();

        if ($request->has('group_id')) {
            $shared_groups->groupId($request->get('group_id'));
        }

        if ($request->has('trading_platform')) {
            $shared_groups->tradingPlatformId($request->get('trading_platform'));
        }

        if ($request->has('login')) {
            $shared_groups->mtAccountLogin($request->get('login'));
        }

        if ($request->has('app_id')) {
            $shared_groups->applicationId($request->get('app_id'));
        }

        if ($request->has('group_name')) {
            $shared_groups->groupName($request->get('group_name'));
        }

        if ($request->has('username')) {
            $username = $request->get('username');
            $shared_groups->whereHas('application', function ($query) use ($username) {
                $query->name($username);
            });
        }

        $shared_groups = $shared_groups->with([
            'mtAccount.application.mainUser',
            'application.mainUser',
            'mtGroup.tradingPlatform:id,name',
        ])
        ->withCount([
            'mtAccounts' => function ($query) {
                $query->sharedGroupWithParentRelation();
            },
            'appAvailableGroups' => function ($query) {
                $query->sharedGroupWithParentRelation();
            }
        ])
        ->latest('id');

        if ($export) {
            return $shared_groups;
        }

        $trading_platforms = TradingPlatform::query()->pluck('name', 'id')->toArray();

        $shared_groups = $shared_groups->paginate();

        return view('templates.crm.admin.mt_groups_shared.index', compact(
            'shared_groups',
            'trading_platforms',
            'request'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $app_id = request('app_id');

        $mt_accounts = MtAccount::query();

        if ($app_id) {
            $mt_accounts->where('application_id', $app_id);
        }

        $mt_accounts = $mt_accounts->whereHas('mtGroup', function ($g) {
            $g->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
        })
            ->pluck('login', 'id')
            ->toArray();

        $mt_groups = MtGroup::query()
            ->where('account_type', ['real'])
            ->pluck('name', 'id')
            ->toArray();

        $users = User::query()
            ->select([
                'first_name',
                'last_name',
                'application_id',
            ])
            ->whereHas('application', function ($t) {
                $t->userApplications()->active()->approved()->whereHas('appType', function ($t) {
                    $t->whereIn('name', AppType::$partnerAppTypes);
                });
            })->get();

        return view('templates.crm.admin.mt_groups_shared.create', compact(
            'mt_accounts',
            'mt_groups',
            'users'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        $mt_shared_group = $this->validate(request(), [
            'mt_account_id' => 'nullable|numeric|exists:mt_accounts,id,deleted_at,NULL|required_without:application_id',
            'application_id' => 'nullable|numeric|exists:applications,id,deleted_at,NULL|required_without:mt_account_id',
            'mt_group_id' => ['required', 'numeric', 'exists:mt_groups,id,deleted_at,NULL',
                Rule::unique('mt_groups_shared')->where(function ($query) use ($request) {
                    return $query->where(function ($r) use ($request) {
                        $r->where('mt_account_id', $request->mt_account_id)->where('application_id', $request->application_id);
                    })->whereNull('deleted_at');
                })],
        ]);

        MtGroupShared::query()->create($mt_shared_group);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrel ? redirect()->to($request->referrel) : redirect()->route('mt-groups-shared.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $shared_group = MtGroupShared::with([
            'application.mainUser',
        ])->findOrFail($id);

        $mt_accounts = MtAccount::query()
            ->where('application_id', $shared_group->application_id)
            ->whereHas('mtGroup', function ($g) {
                $g->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
            })
            ->pluck('login', 'id')
            ->toArray();

        $mt_groups = MtGroup::query()->whereIn('account_type', ['real'])->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.mt_groups_shared.edit', compact(
            'shared_group',
            'mt_accounts',
            'mt_groups',
        ));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $shared_group = MtGroupShared::findOrFail($id);

        $this->validate(request(), [
            'mt_account_id' => 'nullable|numeric|exists:mt_accounts,id,deleted_at,NULL',
            'mt_group_id' => ['required', 'numeric', 'exists:mt_groups,id,deleted_at,NULL',
                Rule::unique('mt_groups_shared')->where(function ($query) use ($shared_group) {
                    return $query
                        ->where('id', '!=', $shared_group->id)
                        ->where(function ($r) use ($shared_group) {
                            $r->where('application_id', $shared_group->application_id)
                                ->where('mt_account_id', $shared_group->mt_account_id);
                        })
                        ->whereNull('deleted_at');
                })],
        ]);

        $shared_group->mt_group_id = $request->get('mt_group_id');
        $shared_group->mt_account_id = $request->get('mt_account_id');
        $shared_group->save();

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrel ? redirect()->to($request->referrel) : redirect()->route('mt-groups-shared.index');
    }

    public function destroy(Request $request, $id)
    {
        MtGroupShared::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'mt_group_shareds',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'MetaTrader Shared Groups',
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
