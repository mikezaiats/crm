<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Mail\ExpoBookingConfirmation;
use App\Models\ErrorLog;
use App\Models\ExpoCampaignLead;
use App\Models\ExpoCampaignSlot;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class ExpoCampaignLeadController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $expoCampaignLead = ExpoCampaignLead::query();

        if ($request->has('name')) {
            $expoCampaignLead->name($request->get('name'));
        }

        if ($request->has('email')) {
            $expoCampaignLead->email($request->get('email'));
        }

        if ($request->has('phone')) {
            $expoCampaignLead->phone($request->get('phone'));
        }

        $expoCampaignLead->with([
            'expoCampaignSlot.expoCampaign'
        ]);

        if ($export) {
            return $expoCampaignLead;
        }

        $expoCampaignLeads = $expoCampaignLead->latest('id')->paginate();

        return view('templates.crm.admin.expo_campaign_leads.index', compact('expoCampaignLeads', 'request'));
    }

    public function create()
    {
        $expoCampaignSlots = ExpoCampaignSlot::query()->with('expoCampaign')->get();

        return view('templates.crm.admin.expo_campaign_leads.create', compact('expoCampaignSlots', 'expoCampaignSlots'));
    }

    public function store(Request $request)
    {
        $expoCampaignLead = $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    $slot = ExpoCampaignSlot::find($request->expo_campaign_slot_id);
                    if ($slot) {
                        $exists = ExpoCampaignLead::where('email', $value)
                            ->whereHas('expoCampaignSlot', function ($query) use ($slot) {
                                $query->where('expo_campaign_id', $slot->expo_campaign_id);
                            })
                            ->exists();

                        if ($exists) {
                            $fail('This email has already been registered for this expo campaign.');
                        }
                    }
                }
            ],
            'phone' => [
                'required',
                'string',
            ],
            'expo_campaign_slot_id' => [
                'required',
                'numeric',
                Rule::exists(ExpoCampaignSlot::class, 'id')->withoutTrashed(),
                function ($attribute, $value, $fail) {
                    $slot = ExpoCampaignSlot::query()->with('expoCampaign')->find($value);
                    if ($slot) {
                        $campaign = $slot->expoCampaign;
                        if ($slot->leads()->count() >= $campaign->max_capacity_per_slot) {
                            $fail('The selected campaign slot is full (' . $campaign->max_capacity_per_slot . ' max capacity).');
                        }
                    }
                }
            ],
        ]);

        $lead = ExpoCampaignLead::create($expoCampaignLead);

        if ($request->boolean('should_notify_lead')) {
            Mail::to($expoCampaignLead['email'])->send(new ExpoBookingConfirmation($lead));
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('expo-campaign-leads.index');
    }

    public function show($id)
    {
        $readonly = 'disabled';

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $expoCampaignLead = ExpoCampaignLead::findOrFail($id);

        $expoCampaignSlots = ExpoCampaignSlot::query()->with('expoCampaign')->get();

        return view('templates.crm.admin.expo_campaign_leads.edit', compact('expoCampaignLead', 'readonly', 'expoCampaignSlots'));
    }

    public function update(Request $request, $id)
    {
        $expoCampaignLead = ExpoCampaignLead::findOrFail($id);

        $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                function ($attribute, $value, $fail) use ($request, $id) {
                    $slot = ExpoCampaignSlot::find($request->expo_campaign_slot_id);
                    if ($slot) {
                        $query = ExpoCampaignLead::where('email', $value)
                            ->whereHas('expoCampaignSlot', function ($q) use ($slot) {
                                $q->where('expo_campaign_id', $slot->expo_campaign_id);
                            });

                        if ($id) {
                            $query->where('id', '<>', $id);
                        }

                        if ($query->exists()) {
                            $fail('This email has already been registered for this expo campaign.');
                        }
                    }
                }
            ],
            'phone' => [
                'required',
                'string',
            ],
            'expo_campaign_slot_id' => 'required|exists:expo_campaign_slots,id',
        ]);

        $expoCampaignLead->name = $request->name;
        $expoCampaignLead->email = $request->email;
        $expoCampaignLead->phone = $request->phone;
        $expoCampaignLead->expo_campaign_slot_id = $request->expo_campaign_slot_id;
        $expoCampaignLead->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $expoCampaignLead = ExpoCampaignLead::findOrFail($id);
        $expoCampaignLead->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'expo_campaign_leads',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'ExpoCampaignLeads',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'expo_campaign_leads',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
