<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppType;
use App\Models\ErrorLog;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use Exception;

class AppTypeController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $app_types = AppType::query();

        if ($request->has('name')) {
            $app_types->name($request->get('name'));
        }

        if ($request->has('display_name')) {
            $app_types->displayName($request->get('display_name'));
        }

        if ($export) {
            return $app_types;
        }

        $app_types = $app_types->latest('id')->paginate();

        $affiliateWebsiteArr = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.app_type.index', compact('app_types', 'request', 'affiliateWebsiteArr'));
    }

    public function create()
    {
        $all_websites = AffiliateWebsite::all();

        return view('templates.crm.admin.app_type.create', compact('all_websites'));
    }

    public function store(Request $request)
    {
        $app_type = $this->validate(request(), [
            'name' => 'required|string|max:191|unique:app_types,name,NULL,id,deleted_at,NULL',
            'display_name' => 'nullable|string|max:191',
            'description' => 'nullable|string',
        ]);
        $app_type['websites'] = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));

        AppType::query()->create($app_type);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('app-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-app_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $app_type = AppType::findOrFail($id);

        $app_type->translationObject($locale);
        $all_websites = AffiliateWebsite::all();
        $enabled_websites = json_decode($app_type->websites);

        $obj = new AppType();
        $translatable_fields = $obj->getTranslatable();

        return view('templates.crm.admin.app_type.edit', compact('app_type', 'all_websites', 'enabled_websites', 'translatable_fields', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $app_type = AppType::findOrFail($id);

        $rules = [
            'display_name' => 'nullable|max:191',
            'description' => 'nullable|string',
        ];
        if ($request->get('locale') == config('app.default_locale')) {
            $rules = [
                'name' => 'required|string|max:191|unique:app_types,name,'.$id.',id,deleted_at,NULL',
            ];
        }
        $this->validate(request(), $rules);

        $app_type->name = $request->get('name');
        $app_type->display_name = $request->get('display_name');
        $app_type->description = $request->get('description');
        $app_type->websites = ($request['websites'] ? json_encode($request['websites']) : json_encode([]));
        $app_type->locale = $request->get('locale');
        $app_type->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $app_type = AppType::findOrFail($id);
        $app_type->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_types',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Application Types',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
