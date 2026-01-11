<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\WatchList;
use App\Models\WatchListApplication;
use App\Models\WatchListMtAccount;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WatchListController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;
        $complianceRoles = Role::$compliance;

        $watchLists = WatchList::query()->with(['user','WatchListApplications','WatchListMtAccounts']);

        if (in_array($user->role->name, $complianceRoles)) {
            $roles = array_merge(
                Role::$customer_services,
                Role::$payment_analysis_roles
            );

            $watchLists->whereHas('user.role', function ($q) use ($roles) {
                $q->whereIn('name', $roles);
            });
        } else {
            $watchLists->where('user_id', $user->id);
        }

        if ($request->has('name')) {
            $watchLists->name($request->get('name'));
        }

        $watchLists = $watchLists->latest('id')->paginate();

        return view('templates.crm.admin.watch_list.index', compact('watchLists', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.watch_list.create');
    }

    public function store(Request $request)
    {
        $user = $this->user;

        $name = $request->get('name');

        $watchList = $this->validate(request(), [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('watch_lists')->where(function ($q) use ($user, $name) {
                    return $q
                        ->where('user_id', $user->id)
                        ->where('name', $name)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        WatchList::query()->create([
            'name' => $watchList['name'],
            'user_id' => $user->id,
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('watch-lists.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-watch_list')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $watchList = WatchList::findOrFail($id);

        $watchListCheck = WatchList::isMyWatchList($id);
        if (!$watchListCheck) {
            abort(403);
        }

        return view('templates.crm.admin.watch_list.edit', compact('watchList', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $user = $this->user;

        $watchList = WatchList::findOrFail($id);

        $watchListCheck = WatchList::isMyWatchList($id);
        if (!$watchListCheck) {
            abort(403);
        }

        $name = $request->get('name');

        $this->validate(request(), [
            'name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('watch_lists')->where(function ($q) use ($id, $user, $name) {
                    return $q
                        ->where('id', '!=', $id)
                        ->where('user_id', $user->id)
                        ->where('name', $name)
                        ->whereNull('deleted_at');
                }),
            ],
        ]);

        $watchList->name = $request->get('name');
        $watchList->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('watch-lists.index');
    }

    public function destroy(Request $request, $id)
    {
        $watchList = WatchList::find($id);

        $watchListCheck = WatchList::isMyWatchList($id);
        if (!$watchListCheck) {
            abort(403);
        }

        $watchList->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    /**
     * get watch list for specific application
     *
     * @param  Request  $request
     * @return void
     */
    public function getWatchListAppIds(Request $request)
    {
        $list_ids = [];
        $application_id = $request->get('application_id');
        if ($application_id) {
            $lists = WatchListApplication::query()->where('application_id', $application_id)->get();
            foreach ($lists as $list) {
                $list_ids[] = $list->watch_list_id;
            }
        }

        return response(['list_ids' => $list_ids]);
    }

    public function storeWatchListApplications(Request $request)
    {
        $watch_list_ids = $request->get('watch_list_ids') ?? [];
        $watch_list = $fav_new_list_id = '';

        if (in_array('0', $watch_list_ids)) {
            $fav_new_list_id = WatchList::firstOrCreate([
                'name' => 'favorite',
                'user_id' => $this->user->id,
            ])->id;
            $watch_list_ids[] = $fav_new_list_id;
            unset($watch_list_ids['0']);
        }

        if (!empty($request->get('list_name'))) {
            $watch_list = new WatchList();
            $this->validate(request(), [
                'list_name' => 'required',
            ]);
            $watch_list->name = $request->get('list_name');
            $watch_list->user_id = $this->user->id;
            $watch_list->save();
            $watch_list_ids[] = $watch_list->id;
        }

        $app_id = $request->get('watch_app_id');
        $app_watch_lists = WatchListApplication::query()->where('application_id', $app_id)->pluck('watch_list_id')->toArray();
        if ($app_id && !empty($watch_list_ids)) {
            $to_be_inserted = [];
            foreach ($watch_list_ids as $watch_list_id) {
                if (!in_array($watch_list_id, $app_watch_lists)) {
                    $to_be_inserted[] = [
                        'watch_list_id' => $watch_list_id,
                        'application_id' => $app_id,
                    ];
                }
            }
            WatchListApplication::insert($to_be_inserted);
        }

        $deleted_list = array_diff($app_watch_lists, $watch_list_ids);
        WatchListApplication::query()->where('application_id', $app_id)
            ->whereIn('watch_list_id', $deleted_list)
            ->delete();

        $in_any_list = WatchListApplication::query()->where('application_id', $app_id)->value('id') ?? 0;

        return response([
            'new_list' => $watch_list ? $watch_list->toArray() : '',
            'fav_new_list_id' => $fav_new_list_id,
            'status' => $in_any_list,
        ]);
    }

    /**
     * get watch list for specific meta trader account
     *
     * @param  Request  $request
     * @return void
     */
    public function getWatchListMtAccountIds(Request $request)
    {
        $list_ids = [];
        $watch_list_mt_accounts = WatchListMtAccount::query();
        if ($request->has('mt_account_id')) {
            $watch_list_mt_accounts->mtAccountId($request->get('mt_account_id'));
        }
        $lists = $watch_list_mt_accounts->get();
        foreach ($lists as $list) {
            $list_ids[] = $list->watch_list_id;
        }

        return response(['list_ids' => $list_ids]);
    }

    public function storeWatchListMtAccounts(Request $request)
    {
        $watch_list_ids = $request->get('watch_list_ids') ?? [];
        $watch_list = $fav_new_list_id = '';

        if (in_array('0', $watch_list_ids)) {
            $fav_new_list_id = WatchList::firstOrCreate([
                'name' => 'favorite',
                'user_id' => $this->user->id,
            ])->id;
            $watch_list_ids[] = $fav_new_list_id;
            unset($watch_list_ids['0']);
        }

        if (!empty($request->get('list_name'))) {
            $watch_list = new WatchList();
            $this->validate(request(), [
                'list_name' => 'required',
            ]);
            $watch_list->name = $request->get('list_name');
            $watch_list->user_id = $this->user->id;
            $watch_list->save();
            $watch_list_ids[] = $watch_list->id;
        }

        $mt_id = $request->get('watch_mt_id');
        $app_watch_lists = WatchListMtAccount::query();
        $app_watch_listsArr = $app_watch_lists->mtAccountId($request->get('watch_mt_id'))->get()->pluck('watch_list_id')->toArray();

        if ($mt_id && !empty($watch_list_ids)) {
            $to_be_inserted = [];
            foreach ($watch_list_ids as $watch_list_id) {
                if (!in_array($watch_list_id, $app_watch_listsArr)) {
                    $to_be_inserted[] = [
                        'watch_list_id' => $watch_list_id,
                        'mt_account_id' => $mt_id,
                    ];
                }
            }
            WatchListMtAccount::insert($to_be_inserted);
        }

        $deleted_list = array_diff($app_watch_listsArr, $watch_list_ids);
        $app_watch_lists->mtAccountId($mt_id)
            ->whereIn('watch_list_id', $deleted_list)
            ->delete();

        $in_any_list = WatchListMtAccount::query()->where('mt_account_id', $mt_id)->value('id') ?? 0;

        return response([
            'new_list' => $watch_list ? $watch_list->toArray() : '',
            'fav_new_list_id' => $fav_new_list_id,
            'status' => $in_any_list,
        ]);
    }
}
