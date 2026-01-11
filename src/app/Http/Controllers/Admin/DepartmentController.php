<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $departments = Department::query();

        if ($request->has('name')) {
            $departments->name($request->get('name'));
        }

        $departments = $departments->latest('id')->paginate();

        return view('templates.crm.admin.department.index', compact('departments'));
    }

    public function create()
    {
        return view('templates.crm.admin.department.create');
    }

    public function store(Request $request)
    {
        $departments = $this->validate(request(), [
            'name' => 'required|string|max:191',
        ]);

        Department::query()->create($departments);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('departments.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-department')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $department = Department::findOrFail($id);

        $department->translationObject($locale);
        $obj = new Department();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.department.edit', compact('department', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $department = Department::findOrFail($id);

        $rules = [
            'name' => [
                'required',
                'string',
                'max:191',
            ],
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['name'][] = 'required';
        }

        $validatedData = $request->validate($rules);

        $department->name = $validatedData['name'];
        $department->locale = $request->get('locale');
        $department->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        $request->session()->flash('success', trans('content.deleted_successfully'));

        return redirect()->back();
    }
}
