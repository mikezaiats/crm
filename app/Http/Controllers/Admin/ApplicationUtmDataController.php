<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\ApplicationUtmData;
use App\Http\Controllers\Controller;
use App\Providers\AppServiceProvider;

class ApplicationUtmDataController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $user = $this->user;

        $data = ApplicationUtmData::query()->with([
            'application.mainUser'
        ])->latest()->paginate();

        return view('templates.crm.admin.app_utm_data.index', compact('data', 'request'));
    }

    public function create(Request $request)
    {
        $selected_app_id = $request->get('app_id');

        abort_if(!Application::isMyApplication($selected_app_id), 403);

        $user = User::query()->where('application_id', $selected_app_id)->firstOrFail();

        $attributes = ApplicationUtmData::$utm_attributes;

        $referrer = AppServiceProvider::getRefererUrl($request);

        return view('templates.crm.admin.app_utm_data.create', compact('attributes', 'referrer', 'user'));
    }

    public function store(Request $request)
    {
        $attributes = ApplicationUtmData::$utm_attributes;

        $rules = [
            'application_id' => 'required|exists:applications,id,deleted_at,NULL',
        ];

        foreach ($attributes as $attribute) {
            $rules[$attribute] = [
                'nullable',
                'string',
                'max:191',
                Rule::requiredIf(in_array($attribute, ['utm_campaign', 'utm_content'])),
            ];
        }

        $request->validate($rules);

        $utm_data = array_filter($request->only($attributes));

        ApplicationUtmData::updateOrCreate([
            'application_id' => $request->get('application_id'),
        ], [
            'utm_data' => $utm_data,
        ]);

        $request->session()->flash('success', trans('content.added_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->back();
    }

    public function show($id)
    {
        $utmData = ApplicationUtmData::with([
            'application.mainUser'
        ])->findOrFail($id);

        $readonly = null;
        if (!$this->user->can('edit-application_utm_data')) {
            $readonly = 'disabled';
        }

        return $this->edit($utmData, $readonly);
    }

    public function edit(ApplicationUtmData $utmData, $readonly = null)
    {
        $attributes = ApplicationUtmData::$utm_attributes;

        $user = $utmData->application->mainUser;

        $referrer = AppServiceProvider::getRefererUrl(request());

        return view('templates.crm.admin.app_utm_data.edit', compact('utmData', 'attributes', 'referrer', 'user', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $utmData = ApplicationUtmData::findOrFail($id);

        $attributes = ApplicationUtmData::$utm_attributes;

        $rules = [];

        foreach ($attributes as $attribute) {
            $rules[$attribute] = [
                'nullable',
                'string',
                'max:191',
                Rule::requiredIf(in_array($attribute, ['utm_campaign', 'utm_content'])),
            ];
        }

        $request->validate($rules);

        $utm_data = array_filter($request->only($attributes));

        $utmData->update([
            'utm_data' => $utm_data,
        ]);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return $request->referrer ? redirect()->to($request->referrer) : redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $data = ApplicationUtmData::findOrFail($id);

        $data->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
