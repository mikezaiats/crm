<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\MaterialDimension;
use App\Http\Controllers\Controller;

class MaterialDimensionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $data = MaterialDimension::query();

        if ($request->has('height')) {
            $data->height($request->get('height'));
        }

        if ($request->has('width')) {
            $data->width($request->get('width'));
        }

        $data = $data->latest('id')->paginate();

        return view('templates.crm.admin.material_dimension.index', compact('data', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.material_dimension.create');
    }

    public function store(Request $request)
    {
        $material_dimension = $this->validate(request(), [
            'name' => 'required|string|max:191',
            'height' => 'required|integer|min:1|max:999999',
            'width' => 'required|integer|min:1|max:999999',
        ]);

        MaterialDimension::query()->create($material_dimension);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('material-dimensions.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-material_dimension')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $data = MaterialDimension::findOrFail($id);

        return view('templates.crm.admin.material_dimension.edit', compact('data', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $data = MaterialDimension::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191',
            'height' => 'required|integer|min:1|max:999999',
            'width' => 'required|integer|min:1|max:999999',
        ]);

        $data->name = $request->get('name');
        $data->height = $request->get('height');
        $data->width = $request->get('width');
        $data->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('material-dimensions.index');
    }

    public function destroy(Request $request, $id)
    {
        $data = MaterialDimension::findOrFail($id);
        $data->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
