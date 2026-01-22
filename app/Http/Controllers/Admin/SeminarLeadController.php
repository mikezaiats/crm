<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\SeminarLeadImport;
use App\Jobs\ProcessDataExportJob;
use App\Mail\SeminarLead;
use App\Models\Application;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Role;
use App\Models\SeminarUser;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class SeminarLeadController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $seminar_users = SeminarUser::query();

        $countries = Country::getCountries()->pluck('name', 'id')->toArray();

        if ($request->has('name')) {
            $seminar_users->userName($request->get('name'));
        }

        if ($request->has('email')) {
            $seminar_users->email($request->get('email'));
        }

        if ($request->has('mobile')) {
            $seminar_users->mobile($request->get('mobile'));
        }

        if ($request->has('country_ids')) {
            $seminar_users->country($request->get('country_ids'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $seminar_users->registerFromDate($request->get('from_date'));
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $seminar_users->registerToDate($request->get('to_date'));
        }

        if ($request->has('source')) {
            $seminar_users->source($request->get('source'));
        }

        if ($request->has('attend')) {
            $seminar_users->attend($request->get('attend'));
        }

        if (!$this->user->can('view-assign-seminar-leads')) {
            $seminar_users->where(function ($q) {
                $q->where('account_manager', $this->user->application_id);
            });
        }

        $seminar_users = $seminar_users
            ->with(['inCharge.mainUser'])
            ->withAggregate('country', 'name')
            ->withAggregate('seminar', 'name')
            ->withAggregate('affiliateWebsite', 'name')->latest('id');

        if ($export) {
            return $seminar_users;
        }

        $seminar_users = $seminar_users->paginate();

        return view('templates.crm.admin.seminar_leads.index', compact(
            'seminar_users',
            'request',
            'countries'
        ));
    }

    public function viewAssignSeminarLead($id)
    {
        $seminar = $this->getSeminarLead($id);

        $applications = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$telesales_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.seminar_leads.view-assign-seminar-leads', compact('seminar', 'id', 'applications'));
    }

    public function assignSeminarLead(Request $request, $id)
    {
        $contact_lead = $this->getSeminarLead($id);

        $this->validate(request(), [
            'account_manager' => 'required|exists:applications,id,deleted_at,NULL',
        ]);

        $contact_lead->account_manager = $request->get('account_manager');

        $email_leads = User::query()->where('id', $request->get('account_manager'))->value('email');
        $contact_lead->save();

        Mail::to($email_leads)->locale('en')->send(new SeminarLead($contact_lead, 'en'));

        return redirect()->route('seminars-leads.index');
    }

    public function viewImport()
    {
        return view('templates.crm.admin.seminar_leads.view-import-seminar-leads');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimeTypes:' .
            'application/vnd.ms-office,' .
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
            'application/vnd.ms-excel',
        ]);
        Excel::import(new SeminarLeadImport(), $request->file('file'));

        return redirect()->route('seminars-leads.index')->with('success', trans('content.created_successfully'));
    }

    private function getSeminarLead($id)
    {
        $contact_leads = SeminarUser::query()->where('id', $id);

        if (!$this->user->can('view-assign-seminar-leads')) {
            $contact_leads->where(function ($q) {
                $q->where('account_manager', $this->user->id);
            });
        }

        $contact_leads = $contact_leads->first();

        abort_if(!$contact_leads, 401);

        return $contact_leads;
    }

    public function seminarLeadExport(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'seminar_leads',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Seminar Leads Data',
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

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-seminar-leads')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $contact_leads = $this->getSeminarLead($id);

        return view('templates.crm.admin.seminar_leads.edit', compact('contact_leads', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $contact_leads = $this->getSeminarLead($id);

        $this->validate(request(), [
            'status' => 'required|integer|in:' . implode(',', array_keys($contact_leads::$statues)),
        ]);

        $contact_leads->status = $request->get('status');
        $contact_leads->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('seminars-leads.index');
    }
}
