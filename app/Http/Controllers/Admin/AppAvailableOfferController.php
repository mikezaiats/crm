<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppAvailableOffer;
use App\Models\AppOffer;
use App\Models\AppOfferScenarioGroup;
use App\Models\AppRelation;
use Illuminate\Http\Request;

class AppAvailableOfferController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index(Request $request)
    {
        abort(404);
    }

    public function create(Request $request)
    {
        $application_id = $request->get('app_id');

        abort_if(!$application_id, 403);

        $app_relation = AppRelation::query()
            ->where('child_app_id', $request->get('app_id'))
            ->first();

        $app_offers = AppOffer::query()
            ->where('status', AppOffer::STATUS_APPROVED)
            ->where('application_id', $app_relation->parent_app_id)
            ->with('application');

        $app_offer_scenario_groups = null ;
        $app_offers = $app_offers->get();

        return view('templates.crm.admin.app_available_offer.create', compact(
            'app_relation',
            'app_offers',
            'app_offer_scenario_groups',
            'application_id',
        ));
    }

    public function store(Request $request)
    {
        $app_relation = AppRelation::query()
            ->where('child_app_id', $request->application_id)
            ->first();

        if ($app_relation?->parentApplication?->referralLinksConfig?->type != 1) {
            $rules = [
                'app_offer_scenario_group_id' => 'required|exists:app_offer_scenario_groups,id',
            ];
        } else {
            $rules = [
                'app_offer_id' => 'required|exists:app_offers,id,deleted_at,NULL',
            ];
        }

        $this->validate(request(), $rules);

        AppAvailableOffer::insert([
            'application_id' => $request->application_id,
            'app_offer_id' => $request->app_offer_scenario_group_id ? null : $request->app_offer_id,  # if app_offer_scenario_group_id is filled , we ignore app_offer_id
            'app_offer_scenario_group_id' => $request->app_offer_id ? $request->app_offer_scenario_group_id : null  # if app_offer_id is filled , we ignore app_offer_scenario_group_id
        ]);

        session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('manage-applications.show', [$request->application_id, 'trading-accounts']);
    }

    public function show($id)
    {
        $readonly = null;
        if (!$this->user->can('edit-app_available_offer')) {
            $readonly = 'disabled';
        }

        return $this->edit($id, $readonly);
    }

    public function edit($id, $readonly = null)
    {
        $app_offer_scenario_groups = null ;
        $app_available_offer = AppAvailableOffer::query()->findOrFail($id);

        $app_relation = AppRelation::query()
            ->where('child_app_id', $app_available_offer->application_id)
            ->first();

        $app_offers = AppOffer::query()
            ->where('status', AppOffer::STATUS_APPROVED)
            ->where('application_id', $app_relation->parent_app_id);

        $selected_app_offer = $app_available_offer->appOffer ?? $app_available_offer->appOfferScenarioGroup->appOffer;

        $user_entity = $app_available_offer->application?->affiliateWebsite?->regulation_entity_id;

        # the parent of the application has (Multiple Links Config) so , we should select a specific scenario group.
        if ($app_relation?->parentApplication?->referralLinksConfig?->type != 1) {
            $app_offer_scenario_groups = AppOfferScenarioGroup::query()
                ->whereHas('appOffer', function ($offer) {
                    $offer->where('status', AppOffer::STATUS_APPROVED);
                })->whereHas('OfferScenarioGroup', function ($offer_scenario_group) use ($user_entity) {
                    $offer_scenario_group->whereHas('offerScenarios', function ($scenario) use ($user_entity) {
                        $scenario->whereHas('mtGroup', function ($mt_group) use ($user_entity) {
                            $mt_group->whereHas('affiliateWebsite', function ($website) use ($user_entity) {
                                $website->whereHas('regulationEntity', function ($entity) use ($user_entity) {
                                    $entity->where('id', $user_entity);
                                });
                            });
                        });
                    });
                })->where('app_offer_id', $selected_app_offer->id)
                ->get();
        }

        $app_offers = $app_offers->get();

        return view('templates.crm.admin.app_available_offer.edit', compact(
            'app_relation',
            'app_available_offer',
            'selected_app_offer',
            'app_offers',
            'app_offer_scenario_groups',
            'readonly'
        ));
    }

    public function update(Request $request, $id)
    {
        $app_available_offer = AppAvailableOffer::query()->findOrFail($id);

        $app_relation = AppRelation::query()
            ->where('child_app_id', $app_available_offer->application_id)
            ->first();

        if ($app_relation?->parentApplication?->referralLinksConfig?->type != 1) {
            $rules = [
                'app_offer_scenario_group_id' => 'required|exists:app_offer_scenario_groups,id',
            ];
        } else {
            $rules = [
                'app_offer_id' => 'required|exists:app_offers,id,deleted_at,NULL',
            ];
        }

        $this->validate(request(), $rules);

        if ($app_relation?->parentApplication?->referralLinksConfig?->type != 1) {
            $data = [
                'app_offer_id' => null,
                'app_offer_scenario_group_id' => $request->app_offer_scenario_group_id
            ];
        } else {
            $data = [
                'app_offer_id' => $request->app_offer_id,
                'app_offer_scenario_group_id' => null
            ];
        }

        AppAvailableOffer::query()
            ->where('id', $id)
            ->update($data);

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('manage-applications.show', [$app_available_offer->application_id, 'trading-accounts']);
    }

    public function destroy(Request $request, $id)
    {
    }
}
