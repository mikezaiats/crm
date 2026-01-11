<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpportunityOption;
use Illuminate\Http\Request;

class OpportunityOptionController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $opportunity_options = OpportunityOption::query();

        if ($request->has('name')) {
            $opportunity_options->name($request->get('name'));
        }

        $opportunity_options = $opportunity_options->latest('id')->paginate();

        return view('templates.crm.admin.opportunity_options.index', compact('opportunity_options', 'request'));
    }

    public function create()
    {
        $statuses = OpportunityOption::$statuses;

        return view('templates.crm.admin.opportunity_options.create', compact('statuses'));
    }

    public function store(Request $request)
    {
        $opportunity_option = $this->validate(request(), [
            'display_name' => 'required|string|max:191',
            'slug' => 'required|string|max:191|unique:opportunity_options,name,NULL,id,deleted_at,NULL',
            'active' => 'required|in:0,1',
            'comment_required' => 'required|in:0,1',
        ]);

        OpportunityOption::query()->create([
            'name' => $opportunity_option['slug'],
            'display_name' => $opportunity_option['display_name'],
            'active' => $opportunity_option['active'],
            'comment_required' => $opportunity_option['comment_required'],
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('opportunity-options.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-opportunity_option')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $opportunity_option = OpportunityOption::findOrFail($id);
        $opportunity_option->translationObject($locale);

        $obj = new OpportunityOption();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.opportunity_options.edit', compact('opportunity_option', 'readonly', 'translatable_fields'));
    }

    public function update(Request $request, $id)
    {
        $opportunity_option = OpportunityOption::findOrFail($id);

        $rules['display_name'] = 'required|string|max:191';

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['active'] = 'required|in:0,1';
            $rules['comment_required'] = 'required|in:0,1';
        }

        $this->validate(request(), $rules);

        $opportunity_option->display_name = $request->get('display_name');
        $opportunity_option->active = $request->get('active');
        $opportunity_option->comment_required = $request->get('comment_required');
        $opportunity_option->locale = $request->get('locale');
        $opportunity_option->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $opportunity_option = OpportunityOption::findOrFail($id);

        $opportunity_option->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
