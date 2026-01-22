<?php

namespace App\Http\Controllers\Admin;

use App\Models\ErrorLog;
use Illuminate\Http\Request;
use App\Models\BusinessSector;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Libraries\Manaf\LookupSectors;
use Exception;

class BusinessSectorController extends Controller
{
    private $risk_rates;

    public function __construct()
    {
        $this->risk_rates = BusinessSector::$risk_rates;
    }

    public function index(Request $request, $export = 0)
    {
        $sectors = BusinessSector::query();

        $risk_rates = BusinessSector::$risk_rates;

        if ($request->has('name')) {
            $sectors->name($request->get('name'));
        }

        if ($request->has('risk_rate')) {
            $sectors->riskRate($request->get('risk_rate'));
        }
        if ($export) {
            return $sectors;
        }

        $sectors = $sectors->latest('id')->paginate();

        return view('templates.crm.admin.business_sector.index', compact('sectors', 'request', 'risk_rates'));
    }

    public function create()
    {
        $risk_rates = $this->risk_rates;

        return view('templates.crm.admin.business_sector.create', compact('risk_rates'));
    }

    public function store(Request $request)
    {
        $sector = $this->validate($request, [
            'name' => 'required|max:191|unique:business_sectors,name,NULL,id,deleted_at,NULL',
            'risk_rate' => 'nullable|max:191|in:'.implode(',', (array) $this->risk_rates),
        ]);

        $business_sector = BusinessSector::query()->create($sector);

        $this->integrationWithManaf(class: LookupSectors::class, object: $business_sector, method: 'insert');

        return redirect(route('business-sectors.index'))->with('success', trans('content.created_successfully'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $sector = BusinessSector::findOrFail($id);

        $readonly = null;
        if (!auth()->user()?->can('edit-business_sector')) {
            $readonly = 'disabled';
        }

        return $this->edit($sector, $readonly, $locale);
    }

    public function edit($sector, $readonly, $locale = 'en')
    {
        $translatable_fields = $sector->getTranslatable();
        $sector->translationObject($locale);
        $risk_rates = $this->risk_rates;

        return view('templates.crm.admin.business_sector.edit', compact('sector', 'translatable_fields', 'readonly', 'risk_rates'));
    }

    public function update(Request $request, $id)
    {
        $sector = BusinessSector::findOrFail($id);

        $rules = [
            'name' => 'required|max:191|unique:business_sectors,name,'.$id.',id,deleted_at,NULL',
            'risk_rate' => 'nullable|max:191|in:'.implode(',', (array) $this->risk_rates),
        ];

        if ($request->get('locale') == config('app.fallback_locale')) {
            $rules['risk_rate'] .= '|required';
        }

        $this->validate($request, $rules);

        $sector->name = $request->name;
        $sector->risk_rate = $request->risk_rate;
        $sector->locale = $request->get('locale');
        $sector->save();

        $this->integrationWithManaf(class: LookupSectors::class, object: $sector, method: 'update');

        return back()->with('success', trans('content.updated_successfully'));
    }

    public function destroy($id)
    {
        $sector = BusinessSector::findOrFail($id);
        $sector->delete();

        $this->integrationWithManaf(class: LookupSectors::class, object: $sector, method: 'delete');

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'business_sectors',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Business Sectors',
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
