<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\WebinarLeadImport;
use App\Jobs\ProcessDataExportJob;
use App\Mail\WebinarLead;
use App\Models\Application;
use App\Models\ErrorLog;
use App\Models\Language;
use App\Models\RegulationEntity;
use App\Models\Role;
use App\Models\User;
use App\Models\WebinarGuestUser;
use App\Models\WebinarUser;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class WebinarLeadController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->languages = Language::pluck('name', 'id')->toArray();

        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $webinar_users = WebinarUser::query();

        $regulation_entities = RegulationEntity::getRegulationEntities();

        if ($request->has('name')) {
            $webinar_users->name($request->get('name'));
        }

        if ($request->has('webinar')) {
            $webinar_users->webinarName($request->get('webinar'));
        }

        if ($request->has('email')) {
            $webinar_users->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $webinar_users->phone($request->get('phone'));
        }

        if ($request->has('country')) {
            $webinar_users->country($request->get('country'));
        }

        if ($request->has('from_date')) {
            $webinar_users->fromDate($request->get('from_date'));
        }

        if ($request->has('to_date')) {
            $webinar_users->toDate($request->get('to_date'));
        }

        if ($request->has('source')) {
            $webinar_users->source($request->get('source'));
        }

        if ($request->has('regulation_entity')) {
            $webinar_users->affiliateWebsite($request->get('regulation_entity'));
        }

        if (!$this->user->can('view-assign-webinar-leads')) {
            $webinar_users->where(function ($query) {
                $query->whereHas('user', function ($user) {
                    $user->whereHas('application', function ($application) {
                        $application->userApplications();
                    });
                })->orWhereHas('webinarGuestUsers', function ($guest) {
                    $guest->where('account_manager', $this->user->id);
                });
            });
        }

        $webinar_users = $webinar_users->latest('id')->with([
            'user.country',
            'webinarGuestUsers.country',
            'webinarGuestUsers.inCharge',
            'webinar',
            'user.application.appRelation.closerApplication.mainUser',
        ])->withAggregate('affiliateWebsite', 'name');

        if ($export) {
            return ['data' => $webinar_users];
        }

        $webinar_users = $webinar_users->paginate();

        return view('templates.crm.admin.webinar_leads.index', compact('webinar_users', 'request', 'regulation_entities'));
    }

    public function viewImport()
    {
        return view('templates.crm.admin.webinar_leads.view-import-webinars-leads');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimeTypes:' .
            'application/vnd.ms-office,' .
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,' .
            'application/vnd.ms-excel',
        ]);

        Excel::import(new WebinarLeadImport(), $request->file('file'));

        return redirect()->route('webinars-leads.index')->with('success', trans('content.created_successfully'));
    }

    public function viewAssignWebinarLead($id)
    {
        $webinar = WebinarGuestUser::findOrFail($id);
        $user_ids = Application::getBasedRoleApplicationsObj()->whereHas('user', function ($u) {
            $u->whereHas('role', function ($q) {
                $q->whereIn('name', Role::$telesales_roles);
            });
        })->active()->with('user')->get();

        return view('templates.crm.admin.webinar_leads.view-assign-webinar', compact('webinar', 'id', 'user_ids'));
    }

    public function assignWebinarLead(Request $request, $id)
    {
        $webinar_user = WebinarGuestUser::findOrFail($id);
        $this->validate(request(), [
            'account_manager' => 'required|exists:users,id,deleted_at,NULL',
        ]);

        $webinar_user->account_manager = $request->get('account_manager');

        $account_manager_email = User::query()->where('id', $request->get('account_manager'))->value('email');
        $account_manager = User::query()->where('id', $request->get('account_manager'))->first();

        if ($webinar_user->save()) {
            Mail::to($account_manager_email)->locale('en')->send(new WebinarLead($webinar_user, $account_manager, 'en'));
            session()->flash('success', trans('content.updated_successfully'));
        } else {
            session()->flash('fail', trans('content.something_went_wrong'));
        }

        return redirect(route('webinars-leads.index'));
    }

    public function webinarLeadExport(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'webinar_leads',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Webinar Leads'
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
        if (!$this->user->can('edit-webinar-leads')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $contact_leads = WebinarUser::findOrFail($id);

        return view('templates.crm.admin.webinar_leads.edit', compact('contact_leads', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $contact_leads = WebinarUser::findOrFail($id);

        $this->validate(request(), [
            'status' => 'required|integer|in:' . implode(',', array_keys($contact_leads::$statues)),
        ]);

        $contact_leads->status = $request->get('status');
        $contact_leads->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('webinars-leads.index');
    }
}
