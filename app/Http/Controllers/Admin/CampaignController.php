<?php

namespace App\Http\Controllers\Admin;

use App\Models\AffiliateWebsite;
use App\Models\User;
use App\Models\Campaign;
use App\Models\ErrorLog;
use App\Models\Referral;
use App\Jobs\ProcessDataExportJob;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\CampaignTemplate;
use App\Http\Controllers\Controller;
use Exception;

class CampaignController extends Controller
{
    private $user ;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request, $export = 0)
    {
        $assign_contact = User::query()->whereHas('role', function ($r) {
            $r->where('name', 'marketing');
        })->whereHas('application', function ($a) {
            $a->active();
        })->get();

        $sources = Referral::query()->where('ref_code', '!=', 'campaign')->get();

        $campaigns = Campaign::query();

        $campaigns = $campaigns->with(['referral', 'user']);

        if ($request->has('name')) {
            $campaigns->name($request->get('name'));
        }

        if ($request->has('display_name')) {
            $campaigns->displayName($request->get('display_name'));
        }

        if ($request->has('assign_contact')) {
            $campaigns->assignContact($request->get('assign_contact'));
        }

        if ($request->has('source')) {
            $sources_ids = $request->get('source');
            $campaigns->whereHas('referral', function ($q) use ($sources_ids) {
                $q->whereIn('referral_id', $sources_ids);
            });
        }

        if ($request->has('sort_by')) {
            $direction = $request->get('direction') ?? 'DESC';
            $campaigns->orderBy($request->get('sort_by'), $direction);
        }

        if ($export) {
            return $campaigns;
        }

        $campaigns = $campaigns->latest('id')->paginate();

        return view('templates.crm.admin.campaign.index', compact('campaigns', 'request', 'assign_contact', 'sources'));
    }

    public function create()
    {
        $referrals = Referral::query()->where('ref_code', '!=', 'campaign')->get();

        $templates = CampaignTemplate::orderBy('thumbnail', 'DESC')->get();

        $users = User::query()->whereHas('role', function ($r) {
            $r->whereIn('name', ['marketing', 'moderator', 'leads-generator']);
        })->whereHas('application', function ($a) {
            $a->active();
        })->get();

        $websites = AffiliateWebsite::all();

        return view('templates.crm.admin.campaign.create', compact('referrals', 'users', 'templates', 'websites'));
    }

    public function store(Request $request)
    {
        abort_if(!$this->user->can('create-campaign'), 403);

        $referral_ids = Referral::query()->pluck('id', 'ref_code')->toArray();

        $data = $this->validate(request(), [
            'name' => 'required|alpha_dash|unique:campaigns,name,NULL,id,deleted_at,NULL',
            'display_name' => 'required|string|max:191',
            'referral_id.*' => 'required|numeric|exists:referrals,id,deleted_at,NULL',
            'user_id' => 'nullable|exists:users,id,deleted_at,NULL',
            'with_crypto' => 'required|in:0,1',
            'agent_hash' => 'nullable|' . Rule::requiredIf(!empty($referral_ids['ib']) && in_array($referral_ids['ib'], $request->referral_id ?? [])),
            'referral_hash' => 'nullable|' . Rule::requiredIf(in_array($referral_ids['referral'], $request->referral_id ?? [])),
            'campaign_template_id' => 'required|numeric|exists:campaign_templates,id,deleted_at,NULL',
            'description' => 'nullable|string',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after_or_equal:start_at',
            'websites' => 'nullable|array',
            'websites.*' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
        ]);

        //prepar data to insert many
        $ids = [];
        if ($data && array_key_exists('data', $data)) {
            foreach ($data['referral_id'] as $id) {
                $ids[$id] = [
                    'referral_hash' => null,
                ];
            }
        }

        //add agent hash if exiset
        if ($data && !empty($referral_ids['ib']) && array_key_exists('agent_hash', $data)) {
            $id = $referral_ids['ib'];
            $ids[$id]['referral_hash'] = $data['agent_hash'];
        }

        //add referral hash if exiset
        if ($data && array_key_exists('referral_hash', $data)) {
            $id = $referral_ids['referral'];
            $ids[$id]['referral_hash'] = $data['referral_hash'];
        }

        unset($data['referral_id'], $data['agent_hash'], $data['referral_hash']);

        $campaign = Campaign::query()->create($data);

        $campaign->referral()->attach($ids);
        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('campaigns.index');
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        $readonly = null;
        if (!$this->user->can('edit-campaign')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $locale, $readonly);
    }

    public function edit($id, $locale = 'en', $readonly = null)
    {
        $campaign = Campaign::with(['campaignTemplate', 'user', 'referral'])->findOrFail($id);

        $referrals = Referral::query()->where('ref_code', '!=', 'campaign')->get();

        $templates = CampaignTemplate::orderBy('thumbnail', 'desc')->get();

        $users = User::query()->whereHas('role', function ($r) {
            $r->whereIn('name', ['marketing', 'moderator', 'leads-generator']);
        })->whereHas('application', function ($a) {
            $a->active();
        })->get();

        $referral_hash = $campaign->referral->where('ref_code', 'referral')->first();
        $referral_hash = $referral_hash->pivot->referral_hash ?? null;

        $agent_hash = $campaign->referral->where('ref_code', 'ib')->first();
        $agent_hash = $agent_hash->pivot->referral_hash ?? null;

        $websites = AffiliateWebsite::all();

        return view('templates.crm.admin.campaign.edit', compact('campaign', 'referrals', 'users', 'templates', 'referral_hash', 'agent_hash', 'websites'));
    }

    public function update(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        abort_if(!$this->user->can('edit-campaign'), 403);

        $referral_ids = Referral::query()->pluck('id', 'ref_code')->toArray();

        $data = $this->validate(request(), [
            'name' => "required|alpha_dash|unique:campaigns,name,$id,id,deleted_at,NULL",
            'display_name' => 'required|string|max:191',
            'referral_id' => 'required',
            'referral_id.*' => 'required|numeric|exists:referrals,id,deleted_at,NULL',
            'agent_hash' => 'nullable|' . Rule::requiredIf(in_array($referral_ids['ib'], $request->referral_id ?? [])),
            'referral_hash' => 'nullable|' . Rule::requiredIf(in_array($referral_ids['referral'], $request->referral_id ?? [])),
            'with_crypto' => 'required|in:0,1',
            'user_id' => 'nullable|exists:users,id,deleted_at,NULL',
            'campaign_template_id' => 'required|numeric|exists:campaign_templates,id',
            'description' => 'nullable|string',
            'start_at' => 'required',
            'end_at' => 'required',
            'websites' => 'nullable|array',
            'websites.*' => 'nullable|exists:affiliate_websites,id,deleted_at,NULL',
        ]);

        $ids = [];
        foreach ($data['referral_id'] as $id) {
            $ids[$id] = [
                'referral_hash' => null,
            ];
        }

        //add agent hash if exiset
        if ($data['agent_hash']) {
            $id = $referral_ids['ib'];
            $ids[$id]['referral_hash'] = $data['agent_hash'];
        }

        //add referral hash if exiset
        if ($data['referral_hash']) {
            $id = $referral_ids['referral'];
            $ids[$id]['referral_hash'] = $data['referral_hash'];
        }

        unset($data['referral_id'], $data['agent_hash'], $data['referral_hash']);

        $campaign->update($data);

        $campaign->referral()->sync($ids);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect(route('campaigns.index'));
    }

    public function destroy(Request $request, $id)
    {
        $campaign = Campaign::findOrFail($id);

        $campaign->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'campaigns',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'Campaigns',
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
