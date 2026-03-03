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

        if ($request->filled('type')) {
            $query->whereJsonContains('winner_level', $request->type);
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
            ->with(['mtAccount.application.mainUser', 'updatedBy'])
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
        $participant = MtCampaignParticipant::query()->findOrFail($id);

        if (!$request->filled('winner_level')) {
            return back()->with('error', 'Winner level is required.');
        }
        $winnerLevel = $request->input('winner_level'); // daily / weekly

        ///////////////////////////////////////////////////////////////////
        /// Only Kurdistan Ramadan 2026 supports multiple levels(daily) ///
        ///////////////////////////////////////////////////////////////////
        if ($participant->campaign_name === MtCampaignParticipant::KURDISTAN_RAMADAN_2026_CAMPAIGN_NAME) {
            // only allow daily/weekly
            if (!in_array($winnerLevel, ['daily', 'weekly'])) {
                return back()->with('error', 'Invalid winner level.');
            }

            $levels = $participant->winner_level ?? [];

            if (!is_array($levels)) {
                $levels = [$levels];
            }

            // remove not_set
            $levels = array_filter($levels, fn ($v) => $v !== 'not_set');

            // TOGGLE logic
            if (in_array($winnerLevel, $levels)) {
                // remove it
                $levels = array_filter($levels, fn ($v) => $v !== $winnerLevel);
            } else {
                // add it
                $levels[] = $winnerLevel;
            }

            $levels = array_values($levels);

            $participant->update([
                'is_winner' => count($levels) > 0,
                'winner_level' => count($levels) > 0 ? $levels : ['not_set'],
                'updated_by' => auth()->user()?->id,
            ]);

            return back()->with('success', 'Winner updated successfully.');
        }

        ////////////////////////////////////////////
        /// Other campaigns: single level toggle ///
        ///////////////////////////////////////////
        $currentLevels = $participant->winner_level ?? ['not_set'];

        if (!is_array($currentLevels)) {
            $currentLevels = $currentLevels ? [$currentLevels] : ['not_set'];
        }

        // remove "not_set" always before toggling
        $currentLevels = array_values(array_diff($currentLevels, ['not_set']));

        // toggle selected level
        if (in_array($winnerLevel, $currentLevels)) {
            $currentLevels = array_values(array_diff($currentLevels, [$winnerLevel]));
        } else {
            $currentLevels[] = $winnerLevel;
            $currentLevels = array_values(array_unique($currentLevels));
        }

        // if empty -> back to not_set
        if (empty($currentLevels)) {
            $participant->update([
                'is_winner' => false,
                'winner_level' => ['not_set'],
                'updated_by' => auth()->user()?->id,
            ]);
        } else {
            $participant->update([
                'is_winner' => true,
                'winner_level' => $currentLevels,
                'updated_by' => auth()->user()?->id,
            ]);
        }

        return back()->with('success', 'Winner updated successfully.');
    }
}
