<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Security;
use App\Models\Symbol;
use App\Models\SymbolGroup;
use Illuminate\Http\Request;

class SymbolController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $securities = Security::pluck('name', 'id')->toArray();
        $symbol_groups = SymbolGroup::pluck('name', 'id')->toArray();

        $symbols = Symbol::query();

        if ($security_id = $request->get('security_id')) {
            $symbols->security($security_id);
        }

        if ($symbol_group_id = $request->get('symbol_group_id')) {
            $symbols->basedSymbolGroup($symbol_group_id);
        }

        if ($name = $request->get('name')) {
            $symbols->name($name);
        }

        $symbols = $symbols->with(['symbolGroup'])
            ->latest('id')
            ->paginate();

        return view('templates.crm.admin.symbol.index', compact('symbols', 'securities', 'symbol_groups', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $symbol_groups = SymbolGroup::pluck('name', 'id');

        return view('templates.crm.admin.symbol.create', compact('symbol_groups'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     */
    public function store(Request $request)
    {
        $data = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'symbol_group_id' => 'required|exists:symbol_groups,id,deleted_at,NULL',
            'base_currency' => 'required|string|max:191',
            'profit_currency' => 'required|string|max:191',
            'digits' => 'required|integer',
            'contract_size' => 'required|numeric',
        ]);

        Symbol::create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('symbols.index');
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
        $symbol = Symbol::findOrFail($id);
        $symbol_groups = SymbolGroup::pluck('name', 'id');

        return view('templates.crm.admin.symbol.edit', compact('symbol', 'symbol_groups'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param $id
     */
    public function update(Request $request, $id)
    {
        $data = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'base_currency' => 'required|string|max:191',
            'profit_currency' => 'required|string|max:191',
            'digits' => 'required|integer',
        ]);

        Symbol::findOrFail($id)->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('symbols.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
        $symbol = Symbol::findOrFail($id);
        $symbol->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getSymbols(Request $request)
    {
        $symbol = $request->name;

        $symbols = Symbol::query()->where('name', 'LIKE', "%{$symbol}%")->get();

        return response()->json($symbols);
    }
}
