<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timezone;
use Illuminate\Http\Request;

class TimezoneController extends Controller
{
    private $user;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $time_zones = Timezone::query();

        if ($request->has('name')) {
            $time_zones->name($request->get('name'));
        }

        $time_zones = $time_zones->latest('id')->paginate();

        return view('templates.crm.admin.time_zone.index', compact('time_zones', 'request'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('templates.crm.admin.time_zone.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $time_zone = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:timezones,name,NULL,id,deleted_at,NULL',
        ]);

        Timezone::query()->create($time_zone);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('time-zones.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-timezone')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, $readonly = null)
    {
        $time_zone = Timezone::findOrFail($id);

        return view('templates.crm.admin.time_zone.edit', compact('time_zone', 'readonly'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $time_zone = Timezone::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:timezones,name,' . $id . ',id,deleted_at,NULL',
        ];

        $this->validate(request(), $rules);

        $time_zone->name = $request->get('name');

        $request->session()->flash('success', trans('content.updated_successfully'));
        $time_zone->save();

        return redirect()->route('time-zones.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     */
    public function destroy($id)
    {
        Timezone::findOrFail($id)->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
