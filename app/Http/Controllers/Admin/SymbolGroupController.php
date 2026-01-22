<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SymbolGroup;
use Illuminate\Http\Request;

class SymbolGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $symbol_groups = SymbolGroup::latest('id')->paginate();

        return view('templates.crm.admin.symbol_group.index', compact('symbol_groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('templates.crm.admin.symbol_group.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     */
    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => 'required|string|max:191',
        ]);

        $data = $request->all();

        SymbolGroup::create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('symbol-groups.index');
    }

    /**
     * Display the specified resource.
     * @param $id
     */
    public function show($id)
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified resource.
     * @param $id
     */
    public function edit($id)
    {
        $symbol_group = SymbolGroup::query()->findOrFail($id);

        return view('templates.crm.admin.symbol_group.edit', compact('symbol_group'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param $id
     */
    public function update(Request $request, $id)
    {
        $this->validate(request(), [
            'name' => 'required|string|max:191',
        ]);

        $data = $request->all();

        SymbolGroup::query()->findOrFail($id)->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $symbol_group = SymbolGroup::query()->findOrFail($id);
        $symbol_group->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }
}
