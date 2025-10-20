<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MtCampaignParticipant;
use Illuminate\Http\Request;

class MtCampaignParticipantsController extends Controller
{
    public function index(Request $request)
    {
        $campaigns_list = MtCampaignParticipant::query()
            ->select('campaign_name')
            ->distinct()
            ->pluck('campaign_name', 'campaign_name');

        // If campaign name is not provided, return view with message
        if (!$request->has('campaign_name') || $request->campaign_name == '') {
            return view('templates.crm.admin.mt_campaign_participants.index', [
                'mt_campaign_participants' => collect(), // empty collection
                'request' => $request,
                'campaigns_list' => $campaigns_list,
                'no_campaign_selected' => true,
            ]);
        }

        // Continue as usual
        $query = MtCampaignParticipant::query();

        $query->where('campaign_name', $request->campaign_name);

        if ($request->has('login') && $request->login != '') {
            $query->whereHas('mtAccount', function ($q) use ($request) {
                $q->where('login', $request->login);
            });
        }

        if ($request->has('traded_lots') && $request->traded_lots != '') {
            $query->where('traded_lots', '=', $request->traded_lots);
        }

        if ($request->has('date') && $request->date != '') {
            $query->whereDate('achievement_date', '=', $request->date);
        }

        if ($request->has('is_winner') && $request->is_winner !== '') {
            $query->where('is_winner', $request->is_winner);
        }

        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        if ($request->has('sort_per')) {
            switch ($request->get('sort_per')) {
                case 'sort_per_date_asc':
                    $query->orderBy('achievement_date');

                    break;
                case 'sort_per_date_desc':
                    $query->orderBy('achievement_date', 'desc');

                    break;
                case 'sort_per_lots_asc':
                    $query->orderBy('traded_lots');

                    break;
                case 'sort_per_lots_desc':
                    $query->orderBy('traded_lots', 'desc');

                    break;
            }
        }

        $mt_campaign_participants = $query
            ->with(['mtAccount.application.mainUser'])
            ->latest('id')
            ->paginate();

        $campaign_name = $request->campaign_name;

        return view('templates.crm.admin.mt_campaign_participants.index', compact(
            'mt_campaign_participants',
            'mt_campaign_participants',
            'request',
            'campaigns_list',
            'campaign_name'
        ));
    }

    public function updateWinner(Request $request, $id)
    {
        $mt_campaign_participant = MtCampaignParticipant::query()->findOrFail($id);

        if ($request->has('winner_level')) {
            $mt_campaign_participant->update([
                'is_winner' => true,
                'winner_level' => $request->input('winner_level'),
            ]);
        } else {
            $mt_campaign_participant->update([
                'is_winner' => true,
            ]);
        }

        return back()->with('success', 'Winner updated successfully.');
    }
}
