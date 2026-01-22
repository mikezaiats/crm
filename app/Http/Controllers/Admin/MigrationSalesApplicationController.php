<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BulkAssignSalesAppJob;
use App\Models\Application;
use App\Models\AppType;
use App\Models\Country;
use App\Models\OpportunityOption;
use App\Models\RegulationEntity;
use App\Models\Role;
use Illuminate\Http\Request;

class MigrationSalesApplicationController extends Controller
{
    public function index()
    {
        $account_manager_apps = Application::getAllActiveApplications()->hasAccountManagerRelation();
        $active_account_manager_apps = clone $account_manager_apps;
        $active_account_manager_apps = $active_account_manager_apps->active()->get();

        $account_manager_apps = $account_manager_apps->get();

        $app_types = AppType::query()->whereIn('name', AppType::$registrable)->pluck('display_name', 'id')->toArray();

        $countries = Country::query()->pluck('name', 'id')->toArray();

        $nationalities = Country::query()->pluck('nationality', 'id')->toArray();

        $entities = RegulationEntity::query()->pluck('name', 'id')->toArray();

        $opportunity_options = OpportunityOption::pluck('name', 'id')->toArray();

        $opportunity_options['no_opportunity_options'] = trans('content.not_contacted');

        return view('templates.crm.admin.migration.bulk_sales_assign', compact(
            'account_manager_apps',
            'active_account_manager_apps',
            'app_types',
            'countries',
            'nationalities',
            'entities',
            'opportunity_options'
        ));
    }

    public function store(Request $request)
    {
        $opportunity_options_ids = OpportunityOption::all()->pluck('id')->toArray();
        $opportunity_options_ids[] = 'no_opportunity_options';

        $this->validate(request(), [
            'parent_app_id' => 'nullable|exists:applications,id,deleted_at,NULL',
            'closer_app_id' => 'nullable|exists:applications,id,deleted_at,NULL',
            'follower_app_id' => 'nullable|exists:applications,id,deleted_at,NULL',
            'where_type' => 'required|in:match,any',
            'to_acq' => 'required|array',
            'to_acq.*' => 'nullable|exists:applications,id,deleted_at,NULL',
            'to_retention' => 'nullable|array',
            'to_retention.*' => 'nullable|exists:applications,id,deleted_at,NULL',
            'app_types' => 'required|array',
            'app_types.*' => 'nullable|numeric|exists:app_types,id,deleted_at,NULL',
            'countries' => 'required|array',
            'countries.*' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
            'nationalities' => 'required|array',
            'nationalities.*' => 'nullable|numeric|exists:countries,id,deleted_at,NULL',
            'entities' => 'required|array',
            'entities.*' => 'nullable|numeric|exists:regulation_entities,id,deleted_at,NULL',
            'opportunity_options' => 'required|array',
            'opportunity_options.*' => ['nullable', 'in:' . implode(',', (array) $opportunity_options_ids)],
            'from_date' => 'required|date',
            'to_date' => 'required|date',
            'never_logged_in_for_thirty_days' => 'nullable|in:0,1',
            'has_deposited' => 'nullable|in:0,1',
            'has_not_deposited' => 'nullable|in:0,1',
            'has_trading_account' => 'nullable|in:0,1',
            'has_not_real' => 'nullable|in:0,1',
            'include_null_countries' => 'nullable|in:0,1',
            'include_null_citizen' => 'nullable|in:0,1',
            'comment' => 'required|string|max:191',
        ]);

        dispatch(new BulkAssignSalesAppJob($request->all(), auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }

    public function getBulkAssignUsersData(Request $request)
    {
        $reassign = Application::query()->where(function ($t) use ($request) {
            $t->whereHas('user', function ($user) use ($request) {
                $user->where(function ($country) use ($request) {
                    $country->where(function ($c) use ($request) {
                        if ($request->has('countries')) {
                            $c->whereIn('country_id', $request->countries ?? []);
                        }
                        if ($request->has('include_null_countries')) {
                            $c->orWhereNull('country_id');
                        }
                    });

                    $country->where(function ($c) use ($request) {
                        if ($request->has('countries')) {
                            $c->whereIn('citizenship_id', $request->countries ?? []);
                        }
                        if ($request->has('include_null_citizen')) {
                            $c->orWhereNull('citizenship_id');
                        }
                    });
                })->whereHas('role', function ($role) {
                    $role->whereIn('name', Role::$client_roles);
                });
            })->whereHas('affiliateWebsite.regulationEntity', function ($entity) use ($request) {
                if ($request->has('entities')) {
                    $entity->whereIn('id', $request->entities ?? []);
                }
            })->where(function ($opp) use ($request) {
                $opp->whereHas('appOpportunityOption', function ($option) use ($request) {
                    if ($request->has('opportunity_options')) {
                        $option->whereIn('opportunity_option_id', $request->opportunity_options ?? []);
                    }
                })->when(in_array('no_opportunity_options', $request->opportunity_options ?? []), function ($option) {
                    $option->orWhereDoesntHave('appOpportunityOption');
                });
            });

            if ($request->has('app_types')) {
                $t->whereIn('app_type_id', $request->app_types)
                    ->whereBetween('created_at', [$request->from_date, $request->to_date]);
            }

            if ($request->has('has_deposited')) {
                $t->hasDeposit();
            }

            if ($request->has('has_not_deposited')) {
                $t->hasNotDeposit();
            }

            if ($request->has('has_withdrawal')) {
                $t->hasWithdrawn();
            }

            if ($request->has('has_trading_account')) {
                $t->hasReal();
            }

            if ($request->has('has_not_real')) {
                $t->hasNotReal();
            }

            if ($request->has('never_logged_in_for_thirty_days')) {
                $t->neverLoggedInForDays(30);
            }

            if ($request->has('never_logged_in_for_ninety_days')) {
                $t->neverLoggedInForDays(90);
            }
        });

        if ($request->parent_app_id || $request->closer_app_id || $request->follower_app_id) {
            $data = [
                'parent_app_id' => $request->parent_app_id,
                'closer_app_id' => $request->closer_app_id,
                'follower_app_id' => $request->follower_app_id,
            ];

            $data = array_filter($data);

            $reassign->whereHas('appRelation', function ($relation) use ($request, $data) {
                if ($request->where_type == 'any') {
                    $i = 0;
                    foreach ($data as $key => $value) {
                        if ($i == 0) {
                            $relation->where($key, $value);
                        } else {
                            $relation->orWhere($key, $value);
                        }
                        $i++;
                    }
                } else {
                    $relation->where($data);
                }
            });
        } else {
            $reassign->doesntHave('appRelation');
        }

        if ($request->has('active_only')) {
            $reassign->active();
        }

        $data = $reassign->count();

        return response()->json($data);
    }

    public function show()
    {
        redirect()->route('migration_sales_application.index');
    }
}
