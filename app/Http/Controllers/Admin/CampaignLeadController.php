<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\CampaignLeadImport;
use App\Jobs\ProcessDataExportJob;
use App\Models\Application;
use App\Models\CampaignLead;
use App\Models\Country;
use App\Models\ErrorLog;
use App\Models\Role;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class CampaignLeadController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $contact_leads = CampaignLead::query();

        if ($request->has('utm_source')) {
            $contact_leads->source($request->get('utm_source'));
        }

        if ($request->has('utm_medium')) {
            $contact_leads->medium($request->get('utm_medium'));
        }

        if ($request->has('utm_campaign')) {
            $contact_leads->campaign($request->get('utm_campaign'));
        }

        if ($request->has('utm_term')) {
            $contact_leads->term($request->get('utm_term'));
        }

        if ($request->has('utm_content')) {
            $contact_leads->content($request->get('utm_content'));
        }

        if ($request->has('name')) {
            $contact_leads->name($request->get('name'));
        }

        if ($request->has('email')) {
            $contact_leads->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $contact_leads->phone($request->get('phone'));
        }

        if ($request->has('country')) {
            $country_selected = $request->get('country');
            $contact_leads->whereHas('country', function ($c) use ($country_selected) {
                $c->whereIn('id', $country_selected);
            });
        }

        if ($request->has('campaign_name')) {
            $contact_leads->campaignName($request->get('campaign_name'));
        }

        if ($request->has('from_date') && is_valid_date($request->get('from_date'))) {
            $contact_leads->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date') && is_valid_date($request->get('to_date'))) {
            $contact_leads->whereDate('created_at', '<=', $request->to_date);
        }

        if ($this->user->can('view-assign-campaign-lead')) {
            $contact_leads->where(function ($q) {
                $q->whereNull('account_manager')->orWhereHas('inCharge', function ($q) {
                    $q->userApplications();
                });
            });
        } else {
            $contact_leads->where(function ($q) {
                $q->where('account_manager', $this->user->application_id);
            });
        }

        if (isset($request->registered_user)) {
            if ($request->registered_user == CampaignLead::REGISTER) {
                $contact_leads->whereNotNull('user_id');
            } elseif ($request->registered_user == CampaignLead::GUEST) {
                $contact_leads->whereNull('user_id');
            }
        }

        if (isset($request->status)) {
            $contact_leads->where('status', $request->status);
        }

        if ($request->has('year') || empty($request->year)) {
            $contact_leads->year($request->year);
        }

        $contact_leads->withAggregate('country', 'name')->withAggregate('referral', 'name')->latest('id');

        if ($export) {
            return $contact_leads;
        }

        $contact_leads = $contact_leads->with(['inCharge.mainUser'])->paginate();

        $countries = Country::getCountries(true)->pluck('name', 'id')->toArray();

        $app_types = CampaignLead::$app_types;

        $statuses = CampaignLead::$statues;

        return view(
            'templates.crm.admin.campaign_lead.index',
            compact(
                'contact_leads',
                'request',
                'countries',
                'app_types',
                'statuses'
            )
        );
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
        $readonly = null;
        if (!$this->user->can('edit-campaign-lead')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $referral_link = null;
        $contact_leads = $this->getCampaignLead($id);
        $comments = $contact_leads->comments();

        $application_entity = request()->getHost();

        if (empty($contact_leads->user)) {
            $source = source_host($application_entity);
            $referral_link = $source . route('open-account', ['app_type' => 'individual', 'token' => base64_encode(json_encode(['lead_id' => $contact_leads->id]))], false);
        }

        return view('templates.crm.admin.campaign_lead.edit', compact('contact_leads', 'readonly', 'comments', 'referral_link'));
    }

    public function update(Request $request, $id)
    {
        $contact_leads = $this->getCampaignLead($id);

        $this->validate(request(), [
            'status' => 'required|integer|in:' . implode(',', array_keys($contact_leads::$statues)),
        ]);

        $contact_leads->status = $request->get('status');
        $contact_leads->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('campaign-leads.index');
    }

    public function destroy(Request $request, $id)
    {
        $contact_leads = $this->getCampaignLead($id);

        $contact_leads->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'campaign_leads',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Campaign Leads',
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

    public function viewAssignCampaign($id)
    {
        $campaign = $this->getCampaignLead($id);

        $applications = Application::getBasedRoleApplicationsObj()
        ->whereHas('user.role', function ($u) {
            $u->whereIn('name', Role::$account_manager_roles);
        })->active()->with('mainUser')->get();

        return view('templates.crm.admin.campaign_lead.view-assign-campaign-leads', compact('campaign', 'id', 'applications'));
    }

    public function assignCampaign(Request $request, $id)
    {
        $contact_lead = $this->getCampaignLead($id);

        $this->validate(request(), [
            'account_manager' => 'required|exists:applications,id,deleted_at,NULL',
        ]);

        $contact_lead->account_manager = $request->get('account_manager');
        $contact_lead->save();

        return redirect()->route('campaign-leads.index');
    }

    public function viewImport()
    {
        return view('templates.crm.admin.campaign_lead.view-import-campaign-leads');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        try {
            $filePath = $request->file('file')->store('imports');

            $cachePrefix = "import_campaign_leads:{$this->user->id}";
            Cache::forget("{$cachePrefix}:total");
            Cache::forget("{$cachePrefix}:success");
            Cache::forget("{$cachePrefix}:failures");

            Excel::import(new CampaignLeadImport(auth()->user()), $filePath);

            session()->flash('success', __('content.import_started'));

            return redirect()->route('campaign-leads.index');
        } catch (Exception $e) {
            session()->flash('fail', __('content.something_went_wrong'));

            return redirect()->back();
        }
    }

    private function getCampaignLead($id)
    {
        $contact_leads = CampaignLead::query()->where('id', $id);

        if (!$this->user->can('view-assign-campaign-lead')) {
            $contact_leads->where(function ($q) {
                $q->where('account_manager', $this->user->application_id);
            });
        }

        $contact_leads = $contact_leads->first();

        abort_if(!$contact_leads, 401);

        return $contact_leads;
    }
}
