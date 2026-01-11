<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\MigrateAppAvailableGroups;

class MigrationAppAvailableController extends Controller
{
    public function index()
    {
        $mtGroup = MtGroup::query()
            ->where('account_type', 'real')
            ->with('tradingServer:id,display_name')
            ->latest('id')
            ->get();

        $selected_agents = [];

        if (old('agent')) {
            $user = User::query()->where('application_id', old('agent'))->first();
            if ($user) {
                $selected_agents = [
                    $user->application_id,
                    $user->getUserHolderName(),
                ];
            }
        }

        return view('templates.crm.admin.migration.app_available_groups', compact('mtGroup', 'selected_agents'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'from_mt_group_id' => 'required|array',
            'to_mt_group_id' => 'nullable|exists:mt_groups,id|required_if:options,migrate',
            'options' => 'required|in:migrate,delete,add',
            'agent_app_id' => 'nullable|exists:applications,id|required_if:options,add',
        ]);

        try {
            MigrateAppAvailableGroups::dispatch($request);

            session()->flash('info', __('content.process_started'));
        } catch (Exception $e) {
            session()->flash('fail', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'MigrationAppAvailableController',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
