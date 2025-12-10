<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use App\Models\CompanyType;
use Illuminate\Support\Str;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use App\Models\AffiliateWebsite;
use App\Http\Controllers\Controller;
use App\Libraries\Manaf\LookupCompanyTypes;
use Exception;

class CompanyTypeController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $company_types = CompanyType::query();

        if ($request->has('type')) {
            $company_types->type($request->get('type'));
        }

        if ($request->has('key')) {
            $company_types->key($request->get('key'));
        }

        if ($export) {
            return $company_types;
        }

        $company_types = $company_types->latest('id')->paginate();
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.company_type.index', compact('company_types', 'request', 'websites'));
    }

    public function create()
    {
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();

        return view('templates.crm.admin.company_type.create', compact('websites'));
    }

    public function store(Request $request)
    {
        $company_type = $this->validate($request, [
            'type' => 'required|max:191|string|unique:company_types,type,NULL,id,deleted_at,NULL',
        ]);
        $company_type['websites'] = $request['websites'] ?? [];
        $company_type['key'] = Str::slug($company_type['type'], '_');

        $type = CompanyType::query()->create($company_type);

        $this->integrationWithManaf(class :LookupCompanyTypes::class, object:$type, method:'insert');

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('company-types.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $company_type = CompanyType::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-company_type')) {
            $readonly = 'disabled';
        }

        return $this->edit($company_type, $readonly, $locale);
    }

    public function edit($company_type, $readonly, $locale = 'en')
    {
        $translatable_fields = $company_type->getTranslatable();
        $company_type->translationObject($locale);
        $websites = AffiliateWebsite::query()->pluck('site_name', 'id')->toArray();
        $enabled_websites = $company_type->websites ?? [];

        return view('templates.crm.admin.company_type.edit', compact('websites', 'company_type', 'translatable_fields', 'readonly', 'enabled_websites'));
    }

    public function update(Request $request, $id)
    {
        $company_type = CompanyType::findOrFail($id);

        $rules = [
            'type' => 'required|max:191|string|unique:company_types,type,' . $id . ',id,deleted_at,NULL',
        ];

        $this->validate($request, $rules);

        $company_type->type = $request->type;
        $company_type->locale = $request->get('locale');
        $company_type['websites'] = $request['websites'] ?? [];

        $company_type->save();

        $this->integrationWithManaf(class :LookupCompanyTypes::class, object:$company_type, method:'update');

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $company_type = CompanyType::findOrFail($id);
        $company_type->delete();

        $this->integrationWithManaf(class :LookupCompanyTypes::class, object:$company_type, method:'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function getCompanyType(Request $request)
    {
        $id = $request->id;
        $company_type = [];

        $type = CompanyType::find($id);
        if ($type) {
            $company_type = $type->toArray();
        }

        return response($company_type);
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'company_types',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Company Types',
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
