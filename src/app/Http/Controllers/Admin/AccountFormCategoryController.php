<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountFormCategory;
use Illuminate\Http\Request;

class AccountFormCategoryController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $accountFormCategory = AccountFormCategory::query();

        if ($request->has('name')) {
            $accountFormCategory->name($request->get('name'));
        }

        $accountFormCategory = $accountFormCategory->latest('id')->paginate();

        return view('templates.crm.admin.account_form_category.index', compact('accountFormCategory', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.account_form_category.create');
    }

    public function store(Request $request)
    {
        $accountFormCategory = $this->validate(request(), [
            'name' => 'required|unique:account_form_categories,name,NULL,id,deleted_at,NULL',
        ]);
        AccountFormCategory::query()->create($accountFormCategory);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('account-form-categories.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-account_form_category')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $accountFormCategory = AccountFormCategory::findOrFail($id);

        $accountFormCategory->translationObject($locale);
        $obj = new AccountFormCategory();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.account_form_category.edit', compact('accountFormCategory', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $accountFormCategory = AccountFormCategory::findOrFail($id);

        $rules = [
            'name' => 'required|unique:account_form_categories,name,' . $id . ',id,deleted_at,NULL',
        ];
        $this->validate(request(), $rules);

        $accountFormCategory->name = $request->get('name');
        $accountFormCategory->locale = $request->get('locale');
        $accountFormCategory->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $accountFormCategory = AccountFormCategory::findOrFail($id);
        $accountFormCategory->delete();

        $request->session()->flash('status', trans('content.deleted_successfully'));
    }
}
