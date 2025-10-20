<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OfferScenarioDetailsRequest;
use App\Models\OfferScenarioDetail;
use App\Models\OfferScenario;
use App\Models\Security;
use App\Models\Symbol;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class OfferScenarioDetailsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function Index()
    {
    }

    public function IndexScenarioDetails($id)
    {
        $offer_scenario = OfferScenario::query()->with('details.security')->findOrFail($id);
        $editable = true;

        if ($this->user->cannot('edit-offer-scenario', $offer_scenario)) {
            $editable = false;
        }

        return view('templates.crm.admin.offer-scenario-detail.index', compact('offer_scenario', 'editable'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request)
    {
        $offer_scenario = OfferScenario::FindOrFail($request->get('offer_scenario_id'));

        abort_if($this->user->cannot('edit-offer-scenario', $offer_scenario), 403);

        if ($offer_scenario->calculation_model == OfferScenario::BASED_SECURITY) {
            $securities = $offer_scenario->details()->pluck('security_id')->toArray();
            $items = Security::query()->whereNotIn('id', $securities)->whereHas('symbolGroups')->pluck('name', 'id');
            $item_name = 'security_id';
        } elseif ($offer_scenario->calculation_model == OfferScenario::BASED_SYMBOL) {
            $symbols = $offer_scenario->details()->pluck('symbol_id')->toArray();
            $items = Symbol::whereNotIn('id', $symbols)->pluck('name', 'id');
            $item_name = 'symbol_id';
        }

        $values_types = OfferScenarioDetail::$values_types;

        return view('templates.crm.admin.offer-scenario-detail.create', compact('offer_scenario', 'items', 'values_types', 'item_name'));
    }

    public function store(OfferScenarioDetailsRequest $request)
    {
        $data = $request->validated();

        $details = OfferScenarioDetail::create($data);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route(
            'offer-scenario-details.index-details',
            $details->offer_scenario_id
        );
    }

    public function show($id)
    {
        return $this->edit($id);
    }

    public function edit($id)
    {
        $editable = true;

        $detail = OfferScenarioDetail::FindOrFail($id);

        if ($this->user->cannot('edit-offer-scenario', $detail->offerScenario)) {
            $editable = false;
        }

        if ($detail->offerScenario->calculation_model == OfferScenario::BASED_SECURITY) {
            $securities = OfferScenarioDetail::query()
                ->where('offer_scenario_id', $detail->offer_scenario_id)
                ->where('security_id', '!=', $detail->security_id)
                ->pluck('security_id')
                ->toArray();
            $items = Security::query()->whereNotIn('id', $securities)->whereHas('symbolGroups')->pluck('name', 'id');
            $item_name = 'security_id';
        } elseif ($detail->offerScenario->calculation_model == OfferScenario::BASED_SYMBOL) {
            $symbols = OfferScenarioDetail::query()
                ->where('offer_scenario_id', $detail->offer_scenario_id)
                ->where('symbol_id', '!=', $detail->symbol_id)
                ->pluck('symbol_id')
                ->toArray();

            $items = Symbol::whereNotIn('id', $symbols)->pluck('name', 'id');
            $item_name = 'symbol_id';
        }

        $values_types = OfferScenarioDetail::$values_types;

        return view('templates.crm.admin.offer-scenario-detail.edit', compact('detail', 'items', 'values_types', 'editable', 'item_name'));
    }

    public function update(OfferScenarioDetailsRequest $request, $id)
    {
        $data = $request->all();

        $details = OfferScenarioDetail::findOrFail($id);

        abort_if($this->user->cannot('edit-offer-scenario', $details->offerScenario), 403);

        $details->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('offer-scenario-details.index-details', $details->offer_scenario_id);
    }

    public function destroy($id)
    {
        $details = OfferScenarioDetail::findOrFail($id);
        $details->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }
}
