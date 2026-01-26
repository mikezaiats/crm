<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassificationOption;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ClassificationOptionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $classification_options = ClassificationOption::query();
        $statuses = ClassificationOption::$statuses;

        if ($request->has('name')) {
            $classification_options->where('display_name', 'like', '%'.$request->name.'%');
        }

        $classification_options = $classification_options->latest('id')->paginate();

        return view('templates.crm.admin.classification_options.index', compact('request', 'classification_options', 'statuses'));
    }

    public function create()
    {
        $statuses = ClassificationOption::$statuses;

        return view('templates.crm.admin.classification_options.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $option = $this->validate($request, [
            'display_name' => 'required|string|max:255',
            'status' => 'required|between:0,1',
        ]);

        $option['key'] = Str::slug($request->display_name, '-');

        ClassificationOption::query()->create($option);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect(route('classification-options.index'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $option = ClassificationOption::findOrFail($id);
        $readonly = false;

        if (!$this->user->can('edit-classification_option')) {
            $readonly = 'disabled';
        }

        return $this->edit($option, $readonly, $locale);
    }

    public function edit($option, $readonly = false, $locale = 'en')
    {
        $option->translationObject($locale);
        $obj = new ClassificationOption();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.classification_options.edit', compact('option', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $option = ClassificationOption::findOrFail($id);

        $rules = [
            'display_name' => 'required|string|max:255',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['status'] = 'required|between:0,1';
        }
        $this->validate($request, $rules);

        $option->display_name = $request->display_name;
        $option->key = Str::slug($request->display_name, '-');
        $option->status = $request->status;
        $option->locale = $request->get('locale');
        $option->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('classification-options.index'));
    }

    public function destroy($id, Request $request)
    {
        $option = ClassificationOption::findOrFail($id);
        $option->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
