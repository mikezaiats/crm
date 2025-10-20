<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommissionSystemConfig;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CommissionSystemConfigController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $configs = CommissionSystemConfig::query()->paginate();

        return view('templates.crm.admin.commission-system-config.index', compact('configs'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('templates.crm.admin.commission-system-config.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        $commission_system_config = $this->validate(request(), [
            'key' => 'required',
            'value' => 'required',
        ]);

        CommissionSystemConfig::query()->create($commission_system_config);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('commission-system-config.index');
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
        $config = CommissionSystemConfig::findOrFail($id);

        return view('templates.crm.admin.commission-system-config.edit', compact('config'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  Request  $request
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $config = CommissionSystemConfig::findOrFail($id);

        $rules = [
            'key' => 'required',
            'value' => 'required',
        ];

        $config->key = $request->get('key');
        $config->value = $request->get('value');
        $config->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        $this->validate(request(), $rules);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     */
    public function destroy($id)
    {
        $config = CommissionSystemConfig::findOrFail($id);
        $config->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
