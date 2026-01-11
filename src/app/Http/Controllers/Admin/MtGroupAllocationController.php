<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtGroupAllocation;
use Illuminate\Http\Request;

class MtGroupAllocationController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $mtGroupAllocations = MtGroupAllocation::query();

        if ($request->has('name')) {
            $mtGroupAllocations->name($request->get('name'));
        }

        $mtGroupAllocations = $mtGroupAllocations->with(['mtGroup'])->latest('id')->paginate();

        return view('templates.crm.admin.mt_group_allocation.index', compact('mtGroupAllocations', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.mt_group_allocation.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:191|unique:mt_group_allocations,name,NULL,id,deleted_at,NULL',
        ];

        $mtGroupAllocation = $this->validate(request(), $rules);
        MtGroupAllocation::query()->create($mtGroupAllocation);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('mt-group-allocations.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-mt_group_allocation')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $mtGroupAllocation = MtGroupAllocation::findOrFail($id);

        return view('templates.crm.admin.mt_group_allocation.edit', compact('mtGroupAllocation', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $mtGroupAllocation = MtGroupAllocation::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:mt_group_allocations,name,'.$id.',id,deleted_at,NULL',
        ];
        $validatedData = $this->validate(request(), $rules);
        $mtGroupAllocation->name = $validatedData['name'];
        $mtGroupAllocation->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('mt-group-allocations.index');
    }

    public function destroy(Request $request, $id)
    {
        $mtGroupAllocation = MtGroupAllocation::findOrFail($id);
        $mtGroupAllocation->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
