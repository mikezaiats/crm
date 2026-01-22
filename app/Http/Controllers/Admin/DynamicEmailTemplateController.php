<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DynamicEmailTemplate;
use App\Http\Controllers\Controller;

class DynamicEmailTemplateController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $templates = DynamicEmailTemplate::query();

        if ($request->has('title')) {
            $templates->title($request->get('title'));
        }

        $templates = $templates->latest('id')->paginate();

        return view('templates.crm.admin.dynamic_email_template.index', compact('templates', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.dynamic_email_template.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:191',
            'banner' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:4096',
            'description' => 'required|string|max:50000',
        ];

        $this->validate(request(), $rules);

        if ($request->has('banner')) {
            $file = $request->file('banner');
            $file_name = file_upload('/storage/dynamic-email-templates', $file);
        }

        DynamicEmailTemplate::query()->create([
            'title' => $request->get('title'),
            'description' => $request->get('description'),
            'banner_id' => $file_name,
        ]);

        return redirect(route('dynamic-email-templates.index'))->with('success', trans('content.created_successfully'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-dynamic_email_templates')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $template = DynamicEmailTemplate::findOrFail($id);

        $template->translationObject($locale);
        $obj = new DynamicEmailTemplate();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.dynamic_email_template.edit', compact('template', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $template = DynamicEmailTemplate::findOrFail($id);

        $rules = [
            'banner' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:4096',
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['title'] = 'required|string|max:191';
            $rules['description'] = 'required|string|max:50000';
            $rules['status'] = 'required|in:1,0';
        }

        $this->validate(request(), $rules);

        if ($request->has('description')) {
            $template->description = $request->get('description');
        }

        if ($request->has('title')) {
            $template->title = $request->get('title');
        }

        if ($request->has('status')) {
            $template->status = $request->get('status');
        }

        if ($request->has('banner')) {
            $file = $request->file('banner');
            $file_name = file_upload('/storage/dynamic-email-templates', $file);
            $template->banner_id = $file_name;
        }

        $template->locale = $request->get('locale');
        $template->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('dynamic-email-templates.index'));
    }

    public function destroy($id)
    {
        $template = DynamicEmailTemplate::findOrFail($id);
        $template->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
