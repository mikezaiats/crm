<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PDF\PDF;
use App\Mail\OfferActionNotification;
use App\Models\AgentCategory;
use Exception;
use App\Http\Controllers\Controller;
use App\Models\AppOffer;
use App\Models\IbCode;
use App\Models\TradingPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OffersController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function index()
    {
        $app_offers = $this->user->application->clientAppOffers;

        $old_offers = $this->user->application->ibOffer()->with([
            'mtAccount.mtGroup.tradingPlatform',
        ])->get();

        $app_offers = $app_offers->merge($old_offers);

        $app_offers_statuses = AppOffer::$OFFER_STATUS;

        return view('templates.crm.members.view-offers', compact('app_offers', 'app_offers_statuses'));
    }

    public function show($id)
    {
        $app_offer = AppOffer::query()->where('id', $id)->with([
            'IbOfferScenario.OfferScenario.details',
            'appOfferScenarioGroups.offerScenarioGroup.offerScenarios',
            'appOfferScenarioGroups.offerScenarioGroup.globalScenario',
            'appOfferScenarioGroups.offerScenarioGroup.noneGlobalScenario',
        ])->firstOrFail();

        $platforms = TradingPlatform::query()->pluck('name', 'id');

        $ib_list = $app_offer->parentApps($app_offer->application_id, true);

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

        if ($app_offer->categorization_type == AppOffer::CATEGORIZATION_TYPE_AUTOMATIC) {
            $categories = AgentCategory::query()->get();
            $categories_count = count($categories);
        } else {
            $categories = false;
            $categories_count = 1;
        }

        $disable_actions = $app_offer->status == AppOffer::STATUS_PENDING && $this->user->application->approved > 0 && $this->user->application->completed > 0 ? '' : 'hidden';

        return view('templates.crm.members.view-offer', compact([
            'disable_actions',
            'categories_count',
            'categories',
            'app_offer',
            'ib_list',
            'platforms',
            'ib_offer_scenario_details_prepared'
        ]));
    }

    public function approve($id)
    {
        $app_offer = AppOffer::query()->where('id', $id)
            ->whereHas('application', function ($app) {
                $app->where('application_id', $this->user->application->id)->active();
            })->first();

        if ($app_offer && auth()->user()?->can('access-agent-offer')) {
            $app_offer->status = AppOffer::STATUS_APPROVED;
            $app_offer->approval_date = date('Y-m-d H:i:s');
            $app_offer->save();

            $profile_strength = json_decode($app_offer->application->profile_strength, true);
            $profile_strength['ib_offer'] = '1';
            $app_offer->application()->update(['approved' => '2', 'profile_strength' => json_encode($profile_strength)]);
            IbCode::generateIbCode($app_offer->application_id, $app_offer->trading_platform_ids);

            $recipients_emails = [];
            $user_account_manager = $app_offer->application->mainUser->getAccountManager();

            if ($user_account_manager?->email) {
                $recipients_emails[] = $user_account_manager->email;
            }

            if ($recipients_emails) {
                try {
                    Mail::to($recipients_emails)->send(new OfferActionNotification($app_offer, $user_account_manager, 'Approve'));
                } catch (Exception $e) {
                    report_error(['table_name' => 'offers'], $e);
                }
            }

            return session()->flash('success', trans('content.offer_approved_successfully'));
        }

        return session()->flash('fail', trans('content.offer_approve_failed'));
    }

    public function reject(Request $request, $id)
    {
        $validatior = Validator::make($request->all(), [
            'comment' => 'required|max:500'
        ]);
        if (!$validatior->passes()) {
            return response()->json([
                'success' => false,
                'error' => $validatior->errors()->first()
            ]);
        }

        $app_offer = AppOffer::query()->where('id', $id)
            ->whereHas('application', function ($app) {
                $app->where('application_id', $this->user->application->id)->active();
            })->first();

        if ($app_offer && auth()->user()?->can('access-agent-offer')) {
            $app_offer->status = AppOffer::STATUS_NOT_APPROVED;
            $app_offer->update(['comment' => $request->get('comment')]);
            $app_offer->save();

            $recipients_emails = [];
            $user_account_manager = $app_offer->application->mainUser->getAccountManager();

            if ($user_account_manager?->email) {
                $recipients_emails[] = $user_account_manager->email;
            }

            if ($recipients_emails) {
                try {
                    Mail::to($recipients_emails)->send(new OfferActionNotification($app_offer, $user_account_manager, 'Reject'));
                } catch (Exception $e) {
                    report_error(['table_name' => 'offers'], $e);
                }
            }

            return session()->flash('success', trans('content.offer_rejected_successfully'));
        }

        return session()->flash('fail', trans('content.offer_reject_failed'));
    }

    public function export(PDF $pdf, $id)
    {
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

        foreach ($ib_list as $app_id => $parent_id) {
            if ($app_id != $app_offer->application_id && $parent_id) {
                unset($ib_list[$app_id]);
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

        $user_name = $app_offer->application->mainUser->getUserHolderName();
        $view = 'exports.pdf.app_offer';
        $fileName = 'IB Offer' . ' ' . $user_name;

        return $pdf->setView($view)->setFileName($fileName)->setData([
            'app_offer' => $app_offer,
            'ib_offer_scenario_details_prepared' => $ib_offer_scenario_details_prepared,
            'ib_list' => $ib_list,
            'categories' => $categories,
            'categories_count' => $categories_count
        ])->render();
    }
}
