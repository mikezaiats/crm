<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PDF\PDF;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessDataExportJob;
use App\Mail\OfferDeactivatedNotification;
use App\Mail\SendOfferNotification;
use App\Models\AgentCategory;
use App\Models\Application;
use App\Models\AppOffer;
use App\Models\AppOfferScenarioGroup;
use App\Models\AppRelation;
use App\Models\ErrorLog;
use App\Models\IbOfferScenario;
use App\Models\IbOfferScenarioDetails;
use App\Models\OfferScenarioDetail;
use App\Models\TradingPlatform;
use App\Rules\MaxConfigDetailValue;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppOfferController extends Controller
{
    public function index(Request $request, $export = 0)
    {
        $app_offers = AppOffer::query()->whereHas('application', function ($a) {
            $a->active()->userApplications();
        });

        if ($request->has('application_id')) {
            $app_offers->where('application_id', $request->get('application_id'));
        }

        if ($request->has('status')) {
            $app_offers->where('status', $request->get('status'));
        }

        if ($request->has('name')) {
            $app_offers->whereHas('application', function ($a) use ($request) {
                $a->whereHas('user', function ($u) use ($request) {
                    $u->name($request->get('name'));
                });
            });
        }

        $app_offers = $app_offers->with([
            'application.mainUser',
            'application.referralLinksConfig',
            'application.appRelation.closerApplication.mainUser',
            'createdBy.application.appType',
            'createdBy.application.company',
            'appOfferScenarioGroups.OfferScenarioGroup'
        ])->withCount(['singleRegisteredUsers', 'multipleRegisteredUsers'])
            ->withAggregate('agentCategory', 'name')
            ->withAggregate('currency', 'code')
            ->latest('id');

        if ($export) {
            return $app_offers;
        }

        $app_offers = $app_offers->paginate();

        $app_offers_statuses = AppOffer::$OFFER_STATUS;

        return view('templates.crm.admin.app-offer.index', compact('app_offers', 'app_offers_statuses', 'request'));
    }

    public function export(Request $request)
    {
        try {
            $query = $this->index(request: $request, export: true);

            ProcessDataExportJob::dispatch(
                exportType: 'app_offers',
                baseQuery: $query->toSql(),
                bindings: $query->getBindings(),
                filters: $request->all(),
                user: auth()->user(),
                fileName: 'App Offers',
            );

            session()->flash('info', __('content.export_send_by_mail'));
        } catch (Exception $e) {
            session()->flash('info', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'export',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('templates.crm.admin.app-offer.create');
    }

    /**
     * Display the specified resource.
     * @param $id
     * @return mixed
     */
    public function show($id)
    {
        return $this->edit($id);
    }

    /**
     * Show the form for editing the specified resource.
     * @param $id
     */
    public function edit($id)
    {
        $auth_user = auth()->user();

        $app_offers_statuses = AppOffer::$OFFER_STATUS;

        $app_offer = AppOffer::query()
            ->where('id', $id)
            ->with([
                'IbOfferScenario.OfferScenario.details',
                'appOfferScenarioGroups.offerScenarioGroup.offerScenarios',
                'appOfferScenarioGroups.offerScenarioGroup.globalScenario',
                'appOfferScenarioGroups.offerScenarioGroup.noneGlobalScenario',
                'appOfferLog' => fn ($query) => $query->latest('id'),
                'appOfferLog.currency',
            ])->firstOrFail();

        $platforms = TradingPlatform::query()->pluck('name', 'id');

        if ($app_offer->commission_model == AppOffer::MODEL_SHARED_COMMISSION) {
            $ib_list = $app_offer->parentApps($app_offer->application_id, true);
        } else {
            $ib_list[$app_offer->application_id] = null;
        }

        $ib_offer_scenario_details_prepared = [];

        foreach ($app_offer->IbOfferScenarioDetails as $detail) {
            $scenario_id = $detail->offer_scenario_id;
            $details_id = $detail->offer_scenario_detail_id;
            $app_id = $detail->parent_app_id ?? $app_offer->application_id;
            $category_id = $detail->agent_category_id;
            $details_ib_commission = $detail->ib_commission;
            if ($category_id) {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.$category_id.max_ib_commission"] = $details_ib_commission;
            } else {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.max_ib_commission"] = $details_ib_commission;
            }
        }

        $disabled = $auth_user?->can('offer-disabled', $id) ? 'disabled' : '';

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $categories = AgentCategory::query()->get();
            $categories_count = count($categories);
        } else {
            $categories = false;
            $categories_count = 1;
            $categories_count = 1;
        }

        return view('templates.crm.admin.app-offer.edit', compact([
            'categories',
            'categories_count',
            'app_offer',
            'ib_list',
            'app_offers_statuses',
            'platforms',
            'ib_offer_scenario_details_prepared',
            'disabled',
        ]));
    }

    /**
     * Show the form for editing the specified resource.
     * @param $id
     */
    public function tree($id)
    {
        $offer = AppOffer::findOrFail($id);
        $applicationID = $offer->application_id;

        $tree = [];
        $applicationsTree = AppRelation::query()->where('child_app_id', $applicationID)->with(['parentApplication.mainUser', 'childApplication.mainUser'])->first();

        if (isset($applicationsTree)) {
            $tree = $applicationsTree
                ->bloodline()
                ->with(['parentApplication.mainUser', 'childApplication.mainUser'])
                ->get()
                ->toTree()
                ->first()
                ->toArray();

            $tree['parent_application'] = isset($tree['parent_application']) ? $tree['parent_application'] : $tree['child_application'];
            $tree['root'] = true;
        }

        return view('templates.crm.admin.app-offer.tree', compact(['tree']));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return RedirectResponse
     *
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $app_offer = AppOffer::findOrFail($data['app_offer_id']);

        $disabled = auth()->user()?->can('offer-disabled', $data['app_offer_id']);

        if ($disabled) {
            session()->flash('success', trans('content.deny_offer_update'));

            return back();
        }

        if ($app_offer->commission_model == AppOffer::MODEL_SHARED_COMMISSION) {
            $ib_list = $app_offer->parentApps($app_offer->application_id, true);
        } else {
            $ib_list[$app_offer->application_id] = null;
        }

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $field_name = 'offer_scenario.*.*.*.*.max_ib_commission'; # Field name contains values for categories
            $categories_exist = true;
        } else {
            $field_name = 'offer_scenario.*.*.*.max_ib_commission'; # Field name not contains values for categories
            $categories_exist = false;
        }

        $request->validate([
            $field_name => ['nullable', 'numeric'],
        ]);

        $request->validate([
            $field_name => [
                new MaxConfigDetailValue(
                    'max_ib_commission',
                    $request->only('offer_scenario'),
                    $ib_list,
                    $categories_exist
                ),
            ],
        ]);

        if (isset($data['offer_scenario'])) {
            foreach ($data['offer_scenario'] as $scenario_id => $scenario) {
                foreach ($scenario as $detail_id => $details) {
                    foreach ($details as $app_id => $categories) {
                        foreach ($categories as $category_id => $commission) {
                            if ($commission || isset($commission['max_ib_commission'])) {
                                if (!is_int($category_id)) {
                                    $category_id = null;
                                    $commission_val = $commission;
                                } else {
                                    $commission_val = $commission['max_ib_commission'];
                                }

                                $ib_offer_details = [
                                    'app_offer_id' => $data['app_offer_id'],
                                    'offer_scenario_detail_id' => $detail_id,
                                    'offer_scenario_id' => $scenario_id,
                                    'ib_commission' => $commission_val ?? 0,
                                    'parent_app_id' => $app_id != $data['application_id'] ? $app_id : null,
                                    'agent_category_id' => $category_id,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'updated_at' => date('Y-m-d H:i:s'),
                                ];

                                IbOfferScenarioDetails::updateOrCreate([
                                    'app_offer_id' => $data['app_offer_id'],
                                    'offer_scenario_detail_id' => $detail_id,
                                    'offer_scenario_id' => $scenario_id,
                                    'parent_app_id' => $app_id != $data['application_id'] ? $app_id : null,
                                    'agent_category_id' => $category_id,
                                ], $ib_offer_details);
                            }
                        }
                    }
                }
            }
        }

        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('app-offers.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param $id
     */
    public function destroy($id)
    {
        $ib_offer = AppOffer::findOrFail($id);

        if ($ib_offer->isStatus('approved')) {
            return session()->flash('fail', trans('content.cant_delete_approved_offer'));
        }

        $ib_offer->delete();

        return session()->flash('success', trans('content.deleted_successfully'));
    }

    public function exportPdf(PDF $pdf, $id)
    {
        $app_offer = AppOffer::query()->where('id', $id)->with([
            'IbOfferScenario.OfferScenario.details',
            'appOfferScenarioGroups.offerScenarioGroup.offerScenarios',
        ])->firstOrFail();

        $user_name = $app_offer->application->mainUser->getUserHolderName();
        $view = 'exports.pdf.app_offer';
        $fileName = 'IB Offer' . ' ' . $user_name;

        $data = $this->getOfferDetails($id);

        return $pdf->setView($view)->setFileName($fileName)->setData($data)->render();
    }

    public function getOfferDetails($id, $attach = false, $all = true)
    {
        $all = request()->client_type == 'client' ? false : $all;

        $ib_offer_scenario_details_prepared = null;

        $app_offer = AppOffer::query()->where('id', $id)->with([
            'IbOfferScenario.OfferScenario.details',
            'appOfferScenarioGroups.offerScenarioGroup.offerScenarios',
        ])->firstOrFail();

        if ($app_offer->commission_model == AppOffer::MODEL_SHARED_COMMISSION) {
            $ib_list = $app_offer->parentApps($app_offer->application_id, true);
        } else {
            $ib_list[$app_offer->application_id] = null;
        }

        if (!$all) {
            foreach ($ib_list as $app_id => $parent_id) {
                if ($app_id != $app_offer->application_id && $parent_id) {
                    unset($ib_list[$app_id]);
                }
            }
        }

        $global_details = $app_offer->IbOfferScenarioDetails()
            ->whereHas('OfferScenarioDetail', function ($offer_scenario_details) {
                $offer_scenario_details->whereHas('offerScenario', function ($scenario) {
                    $scenario->whereHas('mtGroup', function ($group) {
                        $group->whereHas('affiliateWebsite', function ($website) {
                            $website->where('iso', 'global');
                        });
                    });
                });
            })->get();

        foreach ($global_details as $detail) {
            $scenario_id = $detail->offer_scenario_id;
            $details_id = $detail->offer_scenario_detail_id;
            $app_id = $detail->parent_app_id ?? $app_offer->application_id;
            $category_id = $detail->agent_category_id;
            $details_ib_commission = $detail->ib_commission;
            if ($category_id) {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.$category_id.max_ib_commission"] = $details_ib_commission;
            } else {
                $ib_offer_scenario_details_prepared["offer_scenario.$scenario_id.$details_id.$app_id.max_ib_commission"] = $details_ib_commission;
            }
        }

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $categories = AgentCategory::query()->get();
            $categories_count = count($categories);
        } else {
            $categories = false;
            $categories_count = 1;
        }

        $data = [
            'app_offer' => $app_offer,
            'ib_offer_scenario_details_prepared' => $ib_offer_scenario_details_prepared,
            'ib_list' => $ib_list,
            'categories' => $categories,
            'categories_count' => $categories_count,
        ];

        if ($attach) {
            $data['attachment'] = true;
        }

        return $data;
    }

    /**
     * Change the status for the offer
     * @param $id
     */
    public function sendOffer($id)
    {
        $offer = AppOffer::query()->findOrFail($id);
        $data = $this->getOfferDetails($id, true, false);

        if (!$offer->IbOfferScenarioDetails()->exists()) {
            return session()->flash('fail', trans('content.nullable_offer_commission'));
        } else {
            $offer->update([
                'status' => AppOffer::STATUS_PENDING,
                'comment' => null,
            ]);

            if (in_array($offer->status, [AppOffer::STATUS_PENDING, AppOffer::STATUS_DEACTIVATED])) {
                $offer->Application()->update(['completed' => '2']);

                $source = $offer->application?->affiliateWebsite?->name;

                try {
                    Mail::to($offer->application?->mainUser->email)
                    ->cc($offer->application->mainUser->email)
                    ->send(new SendOfferNotification($offer, $data, $source));
                } catch (Exception $e) {
                }

                return session()->flash('success', trans('content.offer_sent_successfully'));
            }
        }

        return session()->flash('fail', trans('content.offer_sent_failed'));
    }

    public function deactivateOffer($id)
    {
        $request = request();

        $offer = AppOffer::query()->whereIn('status', [AppOffer::STATUS_APPROVED, AppOffer::STATUS_PENDING])->findOrFail($id);

        $offer->update([
            'status' => AppOffer::STATUS_DEACTIVATED,
            'comment' => $request->get('comment'),
        ]);

        $account_manager = $offer->application?->appRelation?->closerApplication?->mainUser?->email;

        try {
            Mail::to($offer->application->mainUser->email)
            ->cc([$account_manager, 'info@ingotbrokers.com'])
            ->send(new OfferDeactivatedNotification($offer));
        } catch (Exception $e) {
        }

        return session()->flash('success', trans('content.offer_deactivated'));
    }

    public function clone()
    {
        $application_id = request('application_id');
        $app_offer_id = request('app_offer_id');

        $app_offer = AppOffer::query()->findOrFail($app_offer_id);

        # not allowed to clone shared commission offer model
        if ($app_offer->commission_model != AppOffer::MODEL_FIXED_PERCENT) {
            return;
        }

        # replicate app offer
        $new_app_offer = $app_offer->replicate(['status', 'approval_date']);
        $new_app_offer->application_id = $application_id;
        $new_app_offer->status = AppOffer::STATUS_INCOMPLETE;
        $new_app_offer->save();

        # replicate offer scenario groups
        $app_offer_scenario_groups = AppOfferScenarioGroup::query()->where('app_offer_id', $app_offer_id)->get();
        foreach ($app_offer_scenario_groups as $app_offer_scenario_group) {
            $new_app_offer_scenario_group = $app_offer_scenario_group->replicate();
            $new_app_offer_scenario_group->app_offer_id = $new_app_offer->id;
            $new_app_offer_scenario_group->save();
        }

        # replicate IB offer scenarios
        $ib_offer_scenarios = IbOfferScenario::query()->where('app_offer_id', $app_offer_id)->get();
        foreach ($ib_offer_scenarios as $scenario) {
            $new_scenario = $scenario->replicate();
            $new_scenario->app_offer_id = $new_app_offer->id;
            $new_scenario->save();
        }

        # replicate ib offer scenario details
        $ib_offer_scenario_details = IbOfferScenarioDetails::query()->where('app_offer_id', $app_offer_id)->get();
        foreach ($ib_offer_scenario_details as $detail) {
            $new_detail = $detail->replicate();
            $new_detail->app_offer_id = $new_app_offer->id;
            $new_detail->save();
        }

        return session()->flash('success', trans('content.offer_successfully_cloned'));
    }

    public function changeDeductScalping($id, $deduct_scalping)
    {
        if (AppOffer::query()->where('id', $id)->update(['deduct_scalping' => $deduct_scalping])) {
            return session()->flash('success', trans('content.updated_successfully'));
        }

        return session()->flash('fail', trans('content.offer_sent_failed'));
    }

    public function viewAgentCategory($app_offer_id)
    {
        $agent_categories = AgentCategory::query()->get();
        $app_offer = AppOffer::query()->where('id', $app_offer_id)->first();

        return view('templates.crm.admin.app-offer.agent-category', compact([
            'agent_categories', 'app_offer',
        ]));
    }

    public function storeAgentCategory()
    {
        $app_offer_id = request()->get('app_offer_id');
        $app_offer = AppOffer::query()->where('id', $app_offer_id)->first();
        $app_offer->agent_category_id = request()->get('agent_category_id');
        $app_offer->save();
        session()->flash('success', trans('content.updated_successfully'));

        return redirect()->route('app-offers.index');
    }

    public function getScenarioDetails()
    {
        $scenario_id = request()->get('scenario_id');
        $app_offer_id = request()->get('app_offer_id');

        $app_offer = AppOffer::query()->findOrFail($app_offer_id);
        $details = OfferScenarioDetail::query()
            ->where('offer_scenario_id', $scenario_id)
            ->get();

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $categories = AgentCategory::query()->get();
        } else {
            $categories = null;
        }

        return response()->json([
            'data' => $details,
            'categories' => $categories,
        ]);
    }

    public function getappOfferScenarioGroups()
    {
        $user_entity = Application::query()->where('id', request()->get('application_id'))->first()?->affiliateWebsite?->regulation_entity_id;
        $app_offer_id = request()->get('app_offer_id');

        $scenarios = AppOfferScenarioGroup::query()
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
            })
            ->where('app_offer_id', $app_offer_id)
            ->with('offerScenarioGroup')
            ->get()
            ->pluck('offerScenarioGroup.name', 'id');

        return response()->json([
            'scenarios' => $scenarios,
        ]);
    }
}
