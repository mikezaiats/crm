<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CampaignTemplate;
use Illuminate\Http\Request;

class CampaignTemplateController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $campaign_template = CampaignTemplate::query();

        if ($request->has('name')) {
            $campaign_template->name($request->get('name'));
        }

        if ($request->has('type')) {
            $campaign_template->type($request->get('type'));
        }

        $campaign_template = $campaign_template->latest('id')->paginate();

        return view('templates.crm.admin.campaign_template.index', compact('campaign_template', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.campaign_template.create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|alpha_dash|unique:campaign_templates,name,NULL,id,deleted_at,NULL',
            'thumbnail' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'type' => 'required|in:1,2',
            'description' => 'nullable|string|max:50000',
        ];

        $this->validate(request(), $rules);

        if ($request->has('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/campaign', $file);
        }

        CampaignTemplate::query()->create([
            'name' => $request->get('name'),
            'path' => 'templates.campaign.default.contents.' . $request->get('name'),
            'description' => $request->get('description'),
            'thumbnail' => $file_name,
            'type' => $request->get('type'),
        ]);

        return redirect(route('campaign-templates.index'))->with('success', trans('content.created_successfully'));
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-campaign_template')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $campaign_template = CampaignTemplate::findOrFail($id);

        return view('templates.crm.admin.campaign_template.edit', compact('campaign_template', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $campaign_template = CampaignTemplate::findOrFail($id);

        $rules = [
            'name' => 'required|alpha_dash|unique:campaign_templates,name,' . $id . ',id,deleted_at,NULL',
            'thumbnail' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:8192',
            'description' => 'nullable|string|max:50000',
            'type' => 'required|in:1,2',
        ];

        $this->validate(request(), $rules);

        $campaign_template->description = $request->get('description');

        if ($request->has('thumbnail')) {
            $file = $request->file('thumbnail');
            $file_name = file_upload('/storage/campaign', $file);

            $campaign_template->thumbnail = $file_name;
            $campaign_template->type = $request->get('type');
        }

        $campaign_template->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('campaign-templates.index'));
    }

    public function destroy(Request $request, $id)
    {
        $CampaignTemplate = CampaignTemplate::findOrFail($id);
        $CampaignTemplate->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
