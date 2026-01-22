<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppType;
use App\Models\CellxpertDefaultRule;
use App\Models\Country;
use Illuminate\Http\Request;

class CellxpertDefaultRuleController extends Controller
{
    public function index(Request $request)
    {
        $cellxpertDefaultRules = CellxpertDefaultRule::paginate();

        $app_types = AppType::query()->whereIn('name', AppType::$partnerAppTypes)->pluck('display_name', 'id')->toArray();

        $countries = Country::query()->pluck('country_code', 'id')->toArray();

        return view('templates.crm.admin.cellxpert_default_rule.index', compact(
            'cellxpertDefaultRules',
            'countries',
            'app_types',
        ));
    }

    public function create()
    {
        $countries = Country::query()->pluck('name', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', AppType::$partnerAppTypes)->pluck('display_name', 'id')->toArray();

        return view('templates.crm.admin.cellxpert_default_rule.create', compact(
            'countries',
            'app_types'
        ));
    }

    public function store(Request $request)
    {
        $cellxpertRule = $request->validate([
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'app_type_id' => 'numeric|exists:app_types,id,deleted_at,NULL',
            'affiliate_id' => 'required|numeric',
        ]);

        // Check for existing record for same app type and country
        $ids = $request['country_ids'];
        $cellxpertOldRules = CellxpertDefaultRule::where('app_type_id', $request['app_type_id'])
            ->where(function ($q) use ($ids) {
                $q->whereJsonContains('country_ids', array_shift($ids));
                foreach ($ids as $country_id) {
                    $q->orWhereJsonContains('country_ids', $country_id);
                }
            })->get();

        foreach ($cellxpertOldRules as $cellxpertOldRule) {
            $country_ids = $cellxpertOldRule->country_ids;
            $new_country_ids = array_values(array_diff($country_ids, $ids));
            $cellxpertOldRule->country_ids = $new_country_ids;
            $cellxpertOldRule->save();
        }

        CellxpertDefaultRule::query()->create($cellxpertRule);

        $request->session()->flash('success', trans('content.added_successfully'));

        return redirect()->route('cellxpert-default-rules.index');
    }

    public function edit($id)
    {
        $cellxpertRule = CellxpertDefaultRule::findOrFail($id);

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $app_types = AppType::query()->whereIn('name', AppType::$partnerAppTypes)->pluck('display_name', 'id')->toArray();

        return view('templates.crm.admin.cellxpert_default_rule.edit', compact(
            'cellxpertRule',
            'countries',
            'app_types'
        ));
    }

    public function update(Request $request, $id)
    {
        $cellxpertRule = CellxpertDefaultRule::findOrFail($id);

        $validation = $request->validate([
            'country_ids' => 'required|array',
            'country_ids.*' => 'required|numeric|exists:countries,id,deleted_at,NULL',
            'app_type_id' => 'numeric|exists:app_types,id,deleted_at,NULL',
            'affiliate_id' => 'required|numeric',
        ]);

        // Check for existing record for same app type and country
        $ids = $request['country_ids'];
        $cellxpertOldRules = CellxpertDefaultRule::where('app_type_id', $request['app_type_id'])
            ->where(function ($q) use ($ids) {
                $q->whereJsonContains('country_ids', array_shift($ids));
                foreach ($ids as $country_id) {
                    $q->orWhereJsonContains('country_ids', $country_id);
                }
            })->get();

        foreach ($cellxpertOldRules as $cellxpertOldRule) {
            $country_ids = $cellxpertOldRule->country_ids;
            $new_country_ids = array_values(array_diff($country_ids, $ids));
            $cellxpertOldRule->country_ids = $new_country_ids;
            $cellxpertOldRule->save();
        }

        $cellxpertRule->app_type_id = $validation['app_type_id'];
        $cellxpertRule->country_ids = $validation['country_ids'];
        $cellxpertRule->affiliate_id = $validation['affiliate_id'];
        $cellxpertRule->save();

        $request->session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('cellxpert-default-rules.index');
    }

    public function destroy(Request $request, $id)
    {
        $cellxpertRule = CellxpertDefaultRule::findOrFail($id);
        $cellxpertRule->delete();

        session()->flash('success', trans('content.deleted_successfully'));
    }
}
