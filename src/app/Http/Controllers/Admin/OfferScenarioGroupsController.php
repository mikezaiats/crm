<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\OfferScenarioGroup;
use App\Models\OfferTerm;
use App\Models\RegulationEntity;
use App\Models\Role;
use Illuminate\Http\Request;

class OfferScenarioGroupsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $offer_scenario_groups = OfferScenarioGroup::query()->paginate();

        $entities = RegulationEntity::query()->with(['affiliateWebsite'])->get();

        return view('templates.crm.admin.offer-scenario-group.index', compact('offer_scenario_groups', 'entities'));
    }

    public function create()
    {
        $applications = Application::query()
            ->whereHas('user.role', function ($t) {
                $t->whereIn('name', Role::$account_manager_roles);
            })->with('user')->get();

        $default_terms = OfferTerm::query()->where('status', 1)->first();

        return view('templates.crm.admin.offer-scenario-group.create', compact('applications', 'default_terms'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => ['required','string', 'max:191'],
            'description' => ['nullable','string'],
            'applications' => 'nullable|exists:applications,id,deleted_at,NULL',
            'terms_id' => 'nullable|exists:offer_terms,id,deleted_at,NULL',
            'custom_terms' => 'nullable',
        ]);

        $data = $request->all();

        if (!isset($data['terms_id'])) {
            $data['terms_id'] = null ;
        }

        $applications = $request->get('applications') ;
        unset($data['applications']);

        $scenario_group = OfferScenarioGroup::create($data);

        foreach ($applications as $application) {
            $scenario_group->applications()->attach($application);
        }

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('offer-scenario-groups.index');
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $offer_scenario_group = OfferScenarioGroup::findOrFail($id);

        $offer_scenario_group_applications = $offer_scenario_group->applications()->pluck('application_id')->toArray();

        $applications = Application::query()
            ->whereHas('user.role', function ($t) {
                $t->whereIn('name', Role::$account_manager_roles);
            })->with('user')->get();

        $default_terms = OfferTerm::query()->where('status', 1)->first();

        return view('templates.crm.admin.offer-scenario-group.edit', compact('default_terms', 'offer_scenario_group', 'applications', 'offer_scenario_group_applications'));
    }

    public function update(Request $request, $id)
    {
        $scenario_group = OfferScenarioGroup::findOrFail($id);

        $this->validate(request(), [
            'name' => 'required|string|max:191',
            'description' => 'nullable|string',
            'applications' => 'nullable|exists:applications,id,deleted_at,NULL',
            'terms_id' => 'nullable|exists:offer_terms,id,deleted_at,NULL',
        ]);

        $data = $request->all();
        if (!isset($data['terms_id'])) {
            $data['terms_id'] = null ;
        }

        $applications = $request->get('applications') ;
        unset($data['applications']);

        $scenario_group->update($data);

        $scenario_group->applications()->sync($applications);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('offer-scenario-groups.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
        $offer_scenario_group = OfferScenarioGroup::findOrFail($id);
        if ($offer_scenario_group->offerScenarios->isEmpty()) {
            $offer_scenario_group->delete();

            return session()->flash('success', trans('content.deleted_successfully'));
        } else {
            return session()->flash('fail', trans('content.delete_failed'));
        }
    }
}
