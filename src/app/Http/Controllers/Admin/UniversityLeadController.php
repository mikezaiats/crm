<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\ErrorLog;
use Illuminate\Http\Request;
use App\Models\UniversityLead;
use App\Jobs\ProcessDataExportJob;
use App\Http\Controllers\Controller;

class UniversityLeadController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $leads = UniversityLead::query();

        if ($request->has('name')) {
            $leads->name($request->get('name'));
        }

        if ($request->has('email')) {
            $leads->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $leads->phone($request->get('phone'));
        }

        if ($request->has('promo_code')) {
            $leads->promoCode($request->get('promo_code'));
        }

        if ($request->has('university_name')) {
            $leads->universityName($request->get('university_name'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $leads->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $leads->whereDate('created_at', '<=', $request->to_date);
        }

        $leads->withAggregate('university', 'name')
                    ->withAggregate('college', 'name')
                    ->latest('id');

        if ($export) {
            return $leads;
        }

        $leads = $leads->paginate();

        return view('templates.crm.admin.university_lead.index', compact('leads', 'request'));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        abort(404);
    }

    public function show($id)
    {
        abort(404);
    }

    public function edit($id, $readonly = null)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy(Request $request, $id)
    {
        $lead = UniversityLead::query()->findOrFail($id);

        $lead->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'university_leads',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'University Leads',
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
