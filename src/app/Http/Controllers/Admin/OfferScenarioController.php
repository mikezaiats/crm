<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\MtGroup;
use App\Models\OfferScenario;
use App\Models\OfferScenarioDetail;
use App\Models\OfferScenarioGroup;
use Illuminate\Http\Request;

class OfferScenarioController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $offer_scenarios = OfferScenario::query()
            ->withAggregate('offerScenarioGroup', 'name')
            ->withAggregate('currency', 'code')
            ->withAggregate('mtGroup', 'name')
            ->with(['offerScenarioGroup'])
            ->latest('id')
            ->paginate();

        $calculation_models = OfferScenario::$CALCULATION_MODELS;

        return view('templates.crm.admin.offer-scenario.index', compact('offer_scenarios', 'calculation_models'));
    }

    public function create()
    {
        $currencies = Currency::query()->where('is_walletable', '1')->pluck('code', 'id');

        $offer_scenario_groups = OfferScenarioGroup::pluck('name', 'id')->toArray();

        $calculation_models = OfferScenario::$CALCULATION_MODELS;

        $mt_groups = MtGroup::query()
            ->whereDoesntHave('mtAccount')
            ->pluck('name', 'id')
            ->toArray();

        return view('templates.crm.admin.offer-scenario.create', compact('mt_groups', 'offer_scenario_groups', 'currencies', 'calculation_models'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'name' => ['required', 'string', 'max:191', 'unique:offer_scenarios,name,NULL,id,deleted_at,NULL'],
            'offer_scenario_group_id' => 'required|exists:offer_scenario_groups,id,deleted_at,NULL',
            'mt_group_id' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'currency_id' => 'required|exists:currencies,id,deleted_at,NULL',
            'calculation_model' => 'required',
        ]);

        $data = $request->all();

        $offer_scenario = OfferScenario::create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('offer-scenario-details.index-details', $offer_scenario->id);
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $offer_scenario = OfferScenario::findOrFail($id);

        $offer_scenario_groups = OfferScenarioGroup::pluck('name', 'id')->toArray();

        $currencies = Currency::query()->where('is_walletable', '1')->pluck('code', 'id');

        $editable = true;

        $calculation_models = OfferScenario::$CALCULATION_MODELS;

        $mt_groups = MtGroup::query()
            ->whereDoesntHave('mtAccount')
            ->pluck('name', 'id')
            ->toArray();

        if ($this->user->cannot('edit-offer-scenario', $offer_scenario)) {
            $editable = false;
        }

        return view('templates.crm.admin.offer-scenario.edit', compact(
            'offer_scenario',
            'offer_scenario_groups',
            'calculation_models',
            'currencies',
            'mt_groups',
            'editable',
        ));
    }

    public function update(Request $request, $id)
    {
        $scenario = OfferScenario::findOrFail($id);

        abort_if($this->user->cannot('edit-offer-scenario', $scenario), 403);

        $this->validate(request(), [
            'name' => 'required|string|max:191',
            'offer_scenario_group_id' => 'required|exists:offer_scenario_groups,id,deleted_at,NULL',
            'currency_id' => 'required|exists:currencies,id,deleted_at,NULL',
            'mt_group_id' => 'required|exists:mt_groups,id,deleted_at,NULL',
            'calculation_model' => 'required',
        ]);

        $data = $request->all();

        $scenario->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('offer-scenario-details.index-details', $id);

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
        $offer_scenario = OfferScenario::findOrFail($id);

        if ($offer_scenario->offerScenarioGroup?->appOfferScenarioGroups?->isEmpty()) {
            $offer_scenario->delete();

            return session()->flash('success', trans('content.deleted_successfully'));
        } else {
            return session()->flash('fail', trans('content.delete_failed'));
        }
    }

    public function clone(Request $request, $id)
    {
        $scenario = OfferScenario::query()->findOrFail($id);
        $attributes = $scenario->getAttributes();

        unset(
            $attributes['id'],
            $attributes['mt_group_id'],
            $attributes['created_at'],
            $attributes['updated_at'],
            $attributes['deleted_at']
        );

        $attributes['name'] = "Cloned Scenario ($scenario->name)";

        $new_scenario = OfferScenario::query()->create((array) $attributes);

        $details = OfferScenarioDetail::query()->where('offer_scenario_id', $id)->get();

        foreach ($details as $detail) {
            $attributes = $detail->getAttributes();

            unset(
                $attributes['id'],
                $attributes['offer_scenario_id'],
                $attributes['created_at'],
                $attributes['updated_at'],
                $attributes['deleted_at']
            );

            $attributes['offer_scenario_id'] = $new_scenario->id;

            OfferScenarioDetail::query()->create((array) $attributes);

            $request->session()->flash('success', trans('content.added_successfully'));
        }

        return redirect()->route('offer-scenarios.index');
    }
}
