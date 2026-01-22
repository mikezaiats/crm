<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\CallHistory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;

class VoipController extends Controller
{
    public function index(Request $request)
    {
        $callHistory = CallHistory::query()
            ->where(function ($q) {
                $q->whereHas('client', function ($c) {
                    $c->whereHas('application', function ($a) {
                        $a->userApplications();
                    });
                })->when(auth()->user()->isAdmin(), function ($c) {
                    $c->orWhereNull('client_user_id');
                });
            });

        if ($request->has('has_recording')) {
            $callHistory->where(function ($q) {
                $q->whereNotNull('record_file')->where('record_file', '!=', '');
            });
        }

        $agentSelected = $request->agent;
        if (!empty($agentSelected)) {
            $callHistory->whereIn('agent_user_id', $agentSelected);
        }

        $callerNumberSelected = $request->caller_number;
        if (!empty($callerNumberSelected)) {
            $callHistory->whereRaw('IF(direction = "inbound", client_number, agent_number) LIKE ?', ['%' . $callerNumberSelected . '%']);
        }

        $callerDestinationSelected = $request->caller_destination;
        if (!empty($callerDestinationSelected)) {
            $callHistory->whereRaw('IF(direction = "inbound", agent_number ,client_number) LIKE ?', ['%' . $callerDestinationSelected . '%']);
        }

        $statusSelected = $request->status;
        if (!empty($statusSelected)) {
            $callHistory->whereIn('status', $statusSelected);
        }

        $directionSelected = $request->direction;
        if (!empty($directionSelected)) {
            $callHistory->where('direction', $directionSelected);
        }

        $stampBeginSelected = $request->start_stamp_begin;
        if (!empty($stampBeginSelected)) {
            $callHistory->where('start_at', '>=', $stampBeginSelected);
        }

        $stampEndSelected = $request->start_stamp_end;
        if (!empty($stampEndSelected)) {
            $callHistory->where('start_at', '<=', $stampEndSelected);
        }

        $clientNameSelected = trim($request->client_name);
        if (!empty($clientNameSelected)) {
            $callHistory->whereHas('client', function ($c) use ($clientNameSelected) {
                $c->name($clientNameSelected);
            });
        }

        $callHistory = $callHistory->with([
            'agent:id,first_name,last_name',
            'client:id,first_name,last_name',
        ])
        ->latest('start_at')
        ->paginate();

        $directionList = CallHistory::CALL_DIRECTIONS;

        $statusesList = CallHistory::STATUES;

        $agentsList = Cache::remember('voip_agents_list', 60 * 60 * 24, function () {
            return CallHistory::query()->whereHas('client', function ($c) {
                $c->whereHas('application', function ($a) {
                    $a->active()->userApplications();
                });
            })
            ->join('users', 'agent_user_id', '=', 'users.id')
            ->selectRaw('DISTINCT(agent_user_id) as id , CONCAT(first_name, " " , last_name) as name')
            ->pluck('name', 'id')
            ->toArray() ?? [];
        });

        $summery = null;
        if ($request->show_summery) {
            $summery = User::query()
                ->whereIntegerInRaw('id', array_keys($agentsList))
                ->with([
                    'role:id,display_name',
                ])
                ->withCount(['agentCalls', 'agentCallsCurrentMonth', 'agentSuccessfulCallsCurrentMonth'])
                ->get();
        }

        return view('templates.crm.admin.voip.index', compact(
            'summery',
            'directionList',
            'statusesList',
            'request',
            'callHistory',
            'agentsList'
        ));
    }
}
