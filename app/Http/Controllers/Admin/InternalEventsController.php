<?php

namespace App\Http\Controllers\Admin;

use App\Jobs\HandleSubscribeGlobalRamadanCampaignJob;
use Throwable;
use App\Models\Role;
use App\Models\Order;
use App\Models\OrderType;
use Illuminate\Http\Request;
use App\Models\InternalEvent;
use App\Mail\NotifyNewRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\StopOutLevelChangedMail;
use App\Jobs\HandleStopOutGroupAdjustmentsJob;

class InternalEventsController extends Controller
{
    private $user;

    public function __construct()
    {
        $this->user = auth()->user();
    }

    public function storeChangeStopOutLevel(Request $request)
    {
        $action = $request->input('action');

        if (!$action || !in_array($action, ['approve', 'reject'])) {
            return response()->json(['status' => false, 'message' => 'Invalid action']);
        }

        if ($action === 'reject') {
            InternalEvent::query()->create([
                'application_id' => $this->user->application_id,
                'event_name' => InternalEvent::STOP_OUT_EVENT,
                'status' => 'rejected',
            ]);

            $request->session()->flash('success', trans('content.response_submitted_successfully'));

            return response()->json(['status' => true]);
        }

        $request->validate([
            'legal_forms_approved' => ['required', 'accepted'],
        ]);

        $mtAccounts = $this->user->application->realMtAccount()->with(['mtGroup'])->get();

        $manualEligibleGroups = InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_MANUAL;

        $automaticEligibleGroups = InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_AUTOMATIC;

        // Filter MT accounts based on manual eligible groups
        $manualMtAccounts = $mtAccounts->filter(function ($account) use ($manualEligibleGroups) {
            return $account->mtGroup && in_array($account->mtGroup->name, $manualEligibleGroups);
        });

        // If there are manual eligible groups, create a pending order
        if ($manualMtAccounts->isNotEmpty()) {
            $orderTypeId = OrderType::query()->where('key', 'stop_out_level_five_percent')->value('id');

            $role = Role::assigneeBasedWorkflow('order', 'stop_out_level_five_percent', $this->user->application->affiliate_website_id);

            $new_order = Order::query()->create([
                'application_id' => $this->user->application_id,
                'user_id' => $this->user->id,
                'order_type_id' => $orderTypeId,
                'status' => Order::STATUS_PENDING,
                'role_id' => $role?->id,
                'ip_address' => ip_address(),
                'executed_by' => $this->user->id,
                'extra_data' => [
                    'mt_account_ids' => $manualMtAccounts->pluck('id')->toArray()
                ],
            ]);

            try {
                $lang = $this->user->language?->abbreviation ?? 'en';

                Mail::to($this->user->email)->send(new StopOutLevelChangedMail(
                    user: $this->user,
                    changedLogins: null,
                    requestStatus: 'pending',
                    lang: $lang
                ));

                Mail::to(Role::$partnership)->send(new NotifyNewRequest($new_order));
            } catch (Throwable $e) {
            }

            $request->session()->flash('success', trans('content.request_was_sent_for_review'));
        } else {
            // Filter MT accounts based on automatic eligible groups
            $automaticMtAccounts = $mtAccounts->filter(function ($account) use ($automaticEligibleGroups) {
                return $account->mtGroup && in_array($account->mtGroup->name, array_keys($automaticEligibleGroups));
            });

            // If there are no manual eligible groups, but there are automatic eligible groups, change MT group
            if ($automaticMtAccounts) {
                dispatch(new HandleStopOutGroupAdjustmentsJob($this->user, $automaticMtAccounts, true, 'automatic'));

                $request->session()->flash('success', trans('content.response_submitted_successfully'));
            }
        }

        InternalEvent::query()->create([
            'application_id' => $this->user->application_id,
            'event_name' => InternalEvent::STOP_OUT_EVENT,
            'status' => 'approved',
        ]);

        return response()->json(['status' => true]);
    }

    public function subscribeGlobalRamadanCampaign(Request $request)
    {
        $action = $request->input('action');

        if (!$action || !in_array($action, ['approve', 'reject'])) {
            return response()->json(['status' => false, 'message' => 'Invalid action']);
        }

        if ($action === 'reject') {
            InternalEvent::query()->create([
                'application_id' => $this->user->application_id,
                'event_name' => InternalEvent::SUBSCRIBE_GLOBAL_RAMADAN_CAMPAIGN_2026,
                'status' => 'rejected',
            ]);

            $request->session()->flash('success', trans('content.response_submitted_successfully'));

            return response()->json(['status' => true]);
        }

        $request->validate([
            'legal_forms_approved' => ['required', 'accepted'],
            'legal_forms_approved_2' => ['required', 'accepted'],
        ]);

        dispatch(new HandleSubscribeGlobalRamadanCampaignJob($this->user));

        InternalEvent::query()->create([
            'application_id' => $this->user->application_id,
            'event_name' => InternalEvent::SUBSCRIBE_GLOBAL_RAMADAN_CAMPAIGN_2026,
            'status' => 'approved',
        ]);

        return response()->json(['status' => true]);N
    }

    public function getInternalEvents($applicationId)
    {
        $internalEvents = InternalEvent::query()
            ->select('id', 'application_id', 'event_name', 'status', 'created_at')
            ->whereHas('application', function ($query) {
                $query->userApplications();
            })
            ->where('application_id', $applicationId)
            ->latest('id')
            ->get();

        return response()->json(['status' => true, 'data' => $internalEvents]);
    }
}
