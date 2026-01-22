<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;

class CampaignReportController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        $assign_contact = User::query()->whereHas('role', function ($r) {
            $r->where('name', 'marketing');
        })->whereHas('application', function ($a) {
            $a->active();
        })->get();

        $user_role = $this->user->role->name;

        $sources = Referral::query()->where('ref_code', '!=', 'campaign')->get();

        $campaigns = Campaign::query();

        $campaigns = $campaigns->with(['referral', 'user']);

        if ($user_role == 'marketing') {
            $campaigns->where('user_id', $this->user->id);
        }

        if ($request->has('name')) {
            $campaigns->name($request->get('name'));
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

        if (in_array($request->get('sort_by'), ['has_deposited', 'registered_users', 'start_at'])) {
            $direction = $request->get('direction') ?? 'DESC';
            $campaigns->orderBy($request->get('sort_by'), $direction);
        }

        $campaigns = $campaigns->latest('id')->paginate();

        return view('templates.crm.admin.campaign_report.index', compact('campaigns', 'request', 'assign_contact', 'sources'));
    }

    public function show($id, $locale = null)
    {
        if (!$locale) {
            $locale = locale();
        }

        abort_if(!$this->user->can('view-campaign_report'), 403);

        return $this->edit($id, $locale);
    }

    public function edit($id, $locale = 'en')
    {
        $campaign = Campaign::query();

        if ($this->user->role->name == 'marketing') {
            $campaign->where('user_id', $this->user->id);
        }

        $campaign = $campaign
            ->where('campaigns.id', $id)
            ->firstOrFail();

        return view('templates.crm.admin.campaign_report.edit', compact('campaign'));
    }

    public function create()
    {
        return redirect(route('campaign-reports.index'));
    }
}
