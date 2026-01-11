<?php

namespace App\Http\Components;

use App\Models\Application;
use App\Models\AppOffer;
use App\Models\AppOfferScenarioGroup;
use App\Models\Currency;
use App\Models\IbOfferScenario;
use App\Models\OfferScenario;
use App\Models\OfferScenarioGroup;
use App\Models\ReferralLinksConfig;
use App\Models\Role;
use App\Models\TradingPlatform;
use App\Rules\ArrayAtLeastItems;
use Livewire\Component;

class CreateIbOffer extends Component
{
    public $application;

    public $application_id;

    public $display_name;

    public $trading_platform_ids = [];

    public $currency_id;

    public $status;

    public $commission_model;

    public $commission_models;

    public array $selected_offer_scenarios = [];

    public array $selected_offer_scenario_groups = [];

    protected function rules()
    {
        $rules = [
            'display_name' => ['required', 'string'],
            'trading_platform_ids' => ['required', 'array'],
            'trading_platform_ids.*' => ['required', 'exists:trading_platforms,id,deleted_at,NULL'],
            'application_id' => 'required|numeric|exists:applications,id,deleted_at,NULL',
            'currency_id' => 'required|numeric|exists:currencies,id,deleted_at,NULL',
            'status' => 'nullable',
            'selected_offer_scenario_groups' => 'required|exists:offer_scenarios,id,deleted_at,NULL',
            'commission_model' => 'required',
        ];

        # at least one scenario should be selected
        if (!empty($this->offer_scenario_groups)) {
            $rules['selected_offer_scenario_groups'] = [new ArrayAtLeastItems(1)];
        }

        return $rules;
    }

    public function render()
    {
        $this->status = 0;

        $this->commission_models = AppOffer::$COMMISSION_MODELS;

        return view('components.create-ib-offer', [
            'platforms' => TradingPlatform::query()->pluck('name', 'id'),
            'currencies' => Currency::query()->where('is_walletable', '1')->pluck('code', 'id'),
            'commission_models' => $this->commission_models,
        ]);
    }

    public function submit()
    {
        $validated = $this->validate();
        $selected_offer_scenario_groups = $validated['selected_offer_scenario_groups'] ;
        unset($validated['selected_offer_scenario_groups'], $validated['selected_offer_scenario_groups'], $validated['selected_offer_scenario_groups'], $validated['referral_links_config']);

        $app_offer = AppOffer::create($validated);
        $app_offer->created_by = auth()->user()->id;
        $app_offer->save();

        if ($selected_offer_scenario_groups) {
            foreach ($selected_offer_scenario_groups as $group) {
                AppOfferScenarioGroup::query()->create([
                    'app_offer_id' => $app_offer->id,
                    'offer_scenario_group_id' => $group
                ]);

                $scenarios = OfferScenario::query()
                    ->whereHas('mtGroup')
                    ->where('offer_scenario_group_id', $group)
                    ->get();

                foreach ($scenarios as $scenario) {
                    IbOfferScenario::create([
                        'app_offer_id' => $app_offer->id,
                        'offer_scenario_id' => $scenario->id,
                    ]);
                }
            }
        }

        ReferralLinksConfig::query()->updateOrCreate([
            'application_id' => $this->application_id,
        ], [
            'type' => $this->referral_links_config ?? '0',
        ]);

        session()->flash('success', trans('content.added_successfully'));

        return redirect(route('app-offers.edit', $app_offer->id));
    }

    public function getOfferScenarioGroupsProperty()
    {
        $user_role = auth()->user() ->role->name ;
        $application_id = auth()->user() ->application_id ;
        $offer_scenario_groups = null;
        $currency = $this->currency_id;
        $platform = $this->trading_platform_ids;

        if ($currency && $platform) {
            $offer_scenario_groups = OfferScenarioGroup::query();
            $offer_scenario_groups = $offer_scenario_groups->whereHas('offerScenarios', function ($offer_scenarios) use ($platform, $currency) {
                $offer_scenarios->whereHas('mtGroup', function ($mt_group) use ($platform, $currency) {
                    $mt_group->whereHas('affiliateWebsite');
                    $mt_group->whereIn('trading_platform_id', $platform)->where('currency_id', $currency);
                })->where('currency_id', $currency);
            });

            $assigned_scenarios = clone $offer_scenario_groups ;

            if (in_array($user_role, Role::$account_manager_roles)) {
                $assigned_scenarios = $assigned_scenarios->whereHas('applications', function ($application) use ($application_id) {
                    $application->where('applications.id', $application_id);
                });

                if ($assigned_scenarios->count()) {
                    $offer_scenario_groups = $assigned_scenarios;
                } else {
                    $offer_scenario_groups = $offer_scenario_groups->whereDoesntHave('applications');
                }
            }
            $offer_scenario_groups = $offer_scenario_groups->get();
        }

        return $offer_scenario_groups;
    }

    public function checkSelectedScenarios($value, $name)
    {
        foreach ($this->selected_offer_scenarios as $account_name => $scenario) {
            foreach ($this->selected_offer_scenarios[$name] as $item) {
                if ($item != $value) {
                    unset($this->selected_offer_scenarios[$name][$item]);
                }
            }
        }
    }

    public function updatedCurrencyId()
    {
        $this->reset('selected_offer_scenario_groups');
    }

    public function updatedTradingPlatformId()
    {
        $this->reset('selected_offer_scenario_groups');
    }

    public function updatedApplicationId()
    {
        $this->application = Application::findOrFail($this->application_id);

        $this->referral_links_config = $this->application?->referralLinksConfig?->type;
    }
}
