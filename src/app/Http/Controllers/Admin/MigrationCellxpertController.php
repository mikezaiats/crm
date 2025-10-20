<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Role;
use App\Models\MtGroup;
use App\Models\ErrorLog;
use App\Models\Application;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Jobs\MigrateCellxpertAffiliate;

class MigrationCellxpertController extends Controller
{
    public function index()
    {
        $mtGroup = MtGroup::query()
            ->where('account_type', 'real')
            ->withAggregate('tradingServer', 'display_name')
            ->latest('id')
            ->get();

        $partners = Application::query()
            ->userApplications()
            ->active()
            ->completed()
            ->approved()
            ->doesntHave('cellxpertApplication')
            ->whereHas('user.role', function ($r) {
                $r->whereIn('name', Role::$agent_roles);
            })
            ->withAggregate('mainUser', 'first_name')
            ->withAggregate('mainUser', 'last_name')
            ->withAggregate('mainUser', 'email')
            ->get();

        return view('templates.crm.admin.migration.app_cellxpert', compact('mtGroup', 'partners'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'application_id' => 'required|exists:applications,id',
            'group_id' => 'required|exists:mt_groups,id',
        ]);

        try {
            MigrateCellxpertAffiliate::dispatch($request);

            session()->flash('info', __('content.process_started'));
        } catch (Exception $e) {
            session()->flash('fail', __('content.request_failed'));

            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id,
                'application_id' => auth()->user()?->application_id,
                'table_name' => 'MigrationCellxpertController',
                'error' => $e->getMessage(),
                'ip_address' => ip_address(),
                'request' => json_encode($request->request->all()),
            ]);
        }

        return redirect()->back();
    }
}
