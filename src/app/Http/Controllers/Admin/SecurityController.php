<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Security;
use App\Models\SecuritySymbolGroup;
use App\Models\SymbolGroup;
use Illuminate\Http\Request;

class SecurityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $securities = Security::latest('id')->paginate();
        $exchangeable_values = Security::$SECURITY_EXCHANGEABLE_VALUES;

        return view('templates.crm.admin.security.index', compact('securities', 'exchangeable_values'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $symbol_groups = SymbolGroup::whereDoesntHave('security')->pluck('name', 'id');

        return view('templates.crm.admin.security.create', compact('symbol_groups'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     */
    public function store(Request $request)
    {
        $data = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'symbol_group_ids' => 'required|exists:symbol_groups,id,deleted_at,NULL',
        ]);

        $security = Security::query()->create([
            'exchangeable' => $request->input('exchangeable') ? 1 : 0,
            'name' => $data['name'],
        ]);

        $security_symbol_groups = [];
        if (!empty($data['symbol_group_ids'])) {
            foreach ($data['symbol_group_ids'] as $symbol_group_id) {
                $security_symbol_groups[] = [
                    'symbol_group_id' => $symbol_group_id,
                    'security_id' => $security->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
            }
        }

        if ($security_symbol_groups) {
            SecuritySymbolGroup::query()->insert($security_symbol_groups);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('securities.index');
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
        $security = Security::query()->findOrFail($id);

        $security_symbol_groups = SecuritySymbolGroup::query()->where('security_id', $id)->pluck('symbol_group_id')->toArray();

        $symbol_groups = SymbolGroup::query()
            ->whereDoesntHave('security', function ($security) use ($security_symbol_groups) {
                $security->whereNotIn('symbol_group_id', $security_symbol_groups);
            })->pluck('name', 'id');

        return view('templates.crm.admin.security.edit', compact('security', 'security_symbol_groups', 'symbol_groups'));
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
            'symbol_group_ids' => 'required|exists:symbol_groups,id,deleted_at,NULL',
        ]);

        $data['exchangeable'] = $request->input('exchangeable') ? 1 : 0;

        Security::query()->findOrFail($id)->update([
            'exchangeable' => $data['exchangeable'],
            'name' => $data['name'],
        ]);

        $old_data = SecuritySymbolGroup::query()->where('security_id', $id)->pluck('symbol_group_id')->toArray();
        if (isset($data['symbol_group_ids'])) {
            $data_to_add = array_diff($data['symbol_group_ids'], $old_data);
            $data_to_remove = array_diff($old_data, $data['symbol_group_ids']);
            if ($data_to_add) {
                $array = [];
                foreach ($data_to_add as $symbol_group) {
                    $array [] = [
                        'symbol_group_id' => $symbol_group,
                        'security_id' => $id,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ];
                }
                if ($array) {
                    SecuritySymbolGroup::query()->insert($array);
                }
            }
        } else {
            $data_to_remove = $old_data;
        }

        if ($data_to_remove) {
            SecuritySymbolGroup::query()->where('security_id', $id)->whereIn('symbol_group_id', $data_to_remove)->delete();
        }

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $security = Security::query()->findOrFail($id);
        if ($security->OfferScenarioDetail->isEmpty()) {
            $security->delete();

            return session()->flash('success', trans('content.deleted_successfully'));
        } else {
            return session()->flash('fail', trans('content.delete_failed'));
        }
    }
}
