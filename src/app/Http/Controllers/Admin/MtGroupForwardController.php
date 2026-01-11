<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtGroup;
use App\Models\MtGroupForward;
use Illuminate\Http\Request;

class MtGroupForwardController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $mtGroupForward = MtGroupForward::query();

        if ($request->has('group_name')) {
            $mtGroupName = $request->get('group_name');
            $mtGroupForward->whereHas('oldMtGroup', function ($g) use ($mtGroupName) {
                $g->name($mtGroupName);
            })->orWhereHas('newMtGroup', function ($g) use ($mtGroupName) {
                $g->name($mtGroupName);
            });
        }

        $mtGroupForward = $mtGroupForward->latest('id')->with([
            'oldMtGroup:id,name',
            'newMtGroup:id,name',
        ])->paginate();

        return view('templates.crm.admin.mt_group_forward.index', compact(
            'request',
            'mtGroupForward'
        ));
    }

    public function create()
    {
        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.mt_group_forward.create', compact('mt_groups'));
    }

    public function store(Request $request)
    {
        $rules = [
            'old_mt_group_id' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL|different:new_mt_group_id|unique:mt_group_forwards,old_mt_group_id,NULL,id,deleted_at,NULL',
            'new_mt_group_id' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL|different:old_mt_group_id|unique:mt_group_forwards,new_mt_group_id,NULL,id,deleted_at,NULL',
        ];

        $mtGroupForward = $this->validate(request(), $rules);

        MtGroupForward::query()->create($mtGroupForward);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-group-forwards.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_group_forward')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mtGroupForward = MtGroupForward::findOrFail($id);

        $mt_groups = MtGroup::query()->pluck('name', 'id')->toArray();

        return view('templates.crm.admin.mt_group_forward.edit', compact('mt_groups', 'mtGroupForward', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $mtGroupForward = MtGroupForward::findOrFail($id);

        $rules = [
            'old_mt_group_id' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL|different:new_mt_group_id|unique:mt_group_forwards,old_mt_group_id,'.$id.',id,deleted_at,NULL',
            'new_mt_group_id' => 'required|numeric|exists:mt_groups,id,deleted_at,NULL|different:old_mt_group_id|unique:mt_group_forwards,new_mt_group_id,'.$id.',id,deleted_at,NULL',
        ];

        $this->validate(request(), $rules);

        $mtGroupForward->old_mt_group_id = $request->get('old_mt_group_id');
        $mtGroupForward->new_mt_group_id = $request->get('new_mt_group_id');
        $mtGroupForward->save();

        session()->flash('success', trans('content.deleted_successfully'));

        return redirect()->route('mt-group-forwards.index');
    }

    public function destroy(Request $request, $id)
    {
        $mtGroupForward = MtGroupForward::findOrFail($id);
        $mtGroupForward->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
