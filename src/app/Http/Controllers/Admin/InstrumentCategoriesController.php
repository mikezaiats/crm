<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstrumentCategory;
use Illuminate\Http\Request;

class InstrumentCategoriesController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $instrumentCategories = InstrumentCategory::query()->withCount('instruments')->paginate();

        return view('templates.crm.admin.instrument_categories.index', compact('instrumentCategories', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.instrument_categories.create');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => 'required',
        ]);

        InstrumentCategory::query()->create([
            'name' => $request['name'],
        ]);

        return redirect()->back();
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-instrument_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id)
    {
        $instrumentCategory = InstrumentCategory::query()->where('id', $id)->first();

        return view('templates.crm.admin.instrument_categories.edit', compact('instrumentCategory'));
    }

    public function update(Request $request, $id)
    {
        $instrumentCategory = InstrumentCategory::findOrFail($id);

        $rules = [
            'name' => 'required|string',
        ];

        $this->validate(request(), $rules);

        $instrumentCategory->name = $request->get('name');

        $instrumentCategory->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('instrument-categories.index');
    }

    public function destroy(Request $request, $id)
    {
        $instrumentCategory = InstrumentCategory::findOrFail($id);

        $instrumentCategory->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
