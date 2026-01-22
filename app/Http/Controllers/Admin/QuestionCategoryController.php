<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionCategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = QuestionCategory::query();

        if ($request->has('name')) {
            $categories->name($request->get('name'));
        }

        if ($request->has('status')) {
            $categories->status($request->get('status'));
        }

        $categories = $categories->latest('id')->paginate();

        $statuses = QuestionCategory::$statuses;

        return view('templates.crm.admin.question_category.index', compact('categories', 'request', 'statuses'));
    }

    public function create()
    {
        $statuses = QuestionCategory::$statuses;

        return view('templates.crm.admin.question_category.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $category = $request->validate([
            'name' => 'required|string|max:191|unique:question_categories,name',
            'status' => 'required|between:0,1',
        ]);

        $category['key'] = Str::slug($category['name'], '_');

        QuestionCategory::query()->create($category);
        $request->session()->flash('success', trans('content.created_successfully'));

        return redirect()->route('question-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $category = QuestionCategory::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-question_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($category, $readonly, $locale);
    }

    public function edit($category, $readonly, $locale = 'en')
    {
        $translatable_fields = $category->getTranslatable();
        $category->translationObject($locale);

        $statuses = QuestionCategory::$statuses;

        return view('templates.crm.admin.question_category.edit', compact('translatable_fields', 'readonly', 'category', 'statuses'));
    }

    public function update(Request $request, $id)
    {
        $category = QuestionCategory::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:191|unique:question_categories,name,'.$id.',id,deleted_at,NULL',
            'key' => 'nullable|max:191|string|unique:question_categories,key,'.$id.',id,deleted_at,NULL|regex:/^\S*$/u',
            'status' => 'nullable|max:191|in:0,1',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['key'] .= '|required';
            $rules['status'] .= '|required';
        }

        $this->validate($request, $rules);

        $category->name = $request->name;
        $category->key = $request->key;
        $category->status = $request->status;
        $category->locale = $request->get('locale');
        $category->save();

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $category = QuestionCategory::findOrFail($id);
        $category->delete();

        return session()->flash('success', trans('deleted_successfully'));
    }
}
