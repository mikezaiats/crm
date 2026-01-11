<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Models\ErrorLog;
use App\Models\ExpoCampaign;
use App\Models\ExpoCampaignSlot;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Exception;

class ExpoCampaignController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $expoCampaigns = ExpoCampaign::query();

        if ($request->has('name')) {
            $expoCampaigns->name($request->get('name'));
        }

        $expoCampaigns->with([
            'slots'
        ]);

        if ($export) {
            return $expoCampaigns;
        }

        $expoCampaigns = $expoCampaigns->latest('id')->paginate();

        return view('templates.crm.admin.expo_campaigns.index', compact('expoCampaigns', 'request'));
    }

    public function create()
    {
        return view('templates.crm.admin.expo_campaigns.create');
    }

    public function store(Request $request)
    {
        $expoCampaign = $this->validate($request, [
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_capacity_per_slot' => 'required|integer|min:1',
            'slots' => 'required|array|min:1',
            'slots.*.date' => 'required|date|after_or_equal:start_date|before_or_equal:end_date',
            'slots.*.start_time' => 'required|date_format:H:i',
            'slots.*.end_time' => 'required|date_format:H:i|after:slots.*.start_time',
        ]);

        $expoCampaign['slug'] = SlugService::createSlug(ExpoCampaign::class, 'slug', $expoCampaign['name']);

        $expo_campaign = ExpoCampaign::create([
            'name' => $expoCampaign['name'],
            'slug' => $expoCampaign['slug'],
            'start_date' => $expoCampaign['start_date'],
            'end_date' => $expoCampaign['end_date'],
            'max_capacity_per_slot' => $expoCampaign['max_capacity_per_slot'],
        ]);

        foreach ($expoCampaign['slots'] as $slot) {
            ExpoCampaignSlot::create([
                'expo_campaign_id' => $expo_campaign->id,
                'date' => $slot['date'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ]);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('expo-campaigns.index');
    }

    public function show($id)
    {
        $readonly = null;
        if (!auth()->user()?->can('edit-expo_campaigns')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $expoCampaign = ExpoCampaign::with('slots')->findOrFail($id);

        return view('templates.crm.admin.expo_campaigns.edit', compact('expoCampaign', 'readonly'));
    }

    public function update(Request $request, $id)
    {
        $expoCampaign = ExpoCampaign::query()->findOrFail($id);

        $data = $this->validate($request, [
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'max_capacity_per_slot' => 'required|integer|min:1',
            'slots' => 'required|array|min:1',
            'slots.*.date' => 'required|date|after_or_equal:start_date|before_or_equal:end_date',
            'slots.*.start_time' => 'required',
            'slots.*.end_time' => 'required|after:slots.*.start_time',
        ]);

        $expoCampaign->update([
            'name' => $data['name'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'max_capacity_per_slot' => $data['max_capacity_per_slot'],
        ]);

        foreach ($data['slots'] as $slot) {
            $expoCampaign->slots()->updateOrCreate([
                'date' => $slot['date'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
            ]);
        }

        $existingSlotIds = collect($data['slots'])->map(function ($slot) use ($expoCampaign) {
            return $expoCampaign->slots()
                ->where('date', $slot['date'])
                ->where('start_time', $slot['start_time'])
                ->where('end_time', $slot['end_time'])
                ->value('id');
        })->filter()->toArray();

        $expoCampaign->slots()->whereNotIn('id', $existingSlotIds)->delete();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->back();
    }

    public function destroy(Request $request, $id)
    {
        $expoCampaign = ExpoCampaign::findOrFail($id);
        $expoCampaign->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'expo_campaigns',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'ExpoCampaigns',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'expo_campaigns',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
