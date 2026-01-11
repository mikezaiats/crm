<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\Translation;
use Illuminate\Http\Request;

class TranslationController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $translations = Translation::query();

        $model_selected = $request->get('model_name');
        if (!empty($model_selected)) {
            $translations->where('model_name', 'like', '%'.$model_selected.'%');
        }

        $field_selected = $request->get('field_name');
        if (!empty($field_selected)) {
            $translations->where('field_name', 'like', '%'.$field_selected.'%');
        }

        $language_selected = $request->get('language');
        if (!empty($language_selected)) {
            $translations->where('locale', 'like', '%'.$language_selected.'%');
        }

        $translations = $translations->latest('id')->paginate();

        return view('templates.crm.admin.translation.index', compact('translations', 'request'));
    }

    public function create()
    {
        $languages = Language::getData(new Language());

        return view('templates.crm.admin.translation.create', compact('languages'));
    }

    public function store(Request $request)
    {
        $translation = $this->validate(request(), [
            'model_name' => 'required|string|max:191',
            'field_name' => 'required|string|max:191',
            'object_id' => 'required|numeric',
            'language_id' => 'required|exists:languages,id,deleted_at,NULL',
            'value' => 'required|string',
        ]);

        $translation['locale'] = Language::query()->where('id', $translation['language_id'])->pluck('abbreviation')->first();
        unset($translation['language_id']);

        Translation::query()->create($translation);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('translations.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-translation')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $translation = Translation::findOrFail($id);

        $languages = Language::getData(new Language());

        return view('templates.crm.admin.translation.edit', compact('translation', 'languages', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $translation = Translation::findOrFail($id);

        $this->validate(request(), [
            'model_name' => 'required|string|max:191',
            'field_name' => 'required|string|max:191',
            'object_id' => 'required|numeric',
            'language_id' => 'required|exists:languages,id,deleted_at,NULL',
            'value' => 'required|string',
        ]);

        $translation->model_name = $request->get('model_name');
        $translation->field_name = $request->get('field_name');
        $translation->object_id = $request->get('object_id');
        $translation->locale = Language::query()->where('id', $request->get('language_id'))->pluck('abbreviation')->first();
        $translation->value = $request->get('value');
        $translation->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('translations.index');
    }

    public function destroy(Request $request, $id)
    {
        $translation = Translation::findOrFail($id);
        $translation->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
