<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\BulkAssignIdAppJob;
use App\Models\Application;
use Illuminate\Http\Request;

class MigrationIdApplicationController extends Controller
{
    public function index()
    {
        $active_account_manager_apps = Application::getAllActiveApplications()->hasAccountManagerRelation()->active()->get();

        return view('templates.crm.admin.migration.bulk_id_app_assign', compact('active_account_manager_apps'));
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'app_ids' => 'required',
            'to_acq' => 'required|array',
            'to_acq.*' => 'nullable|exists:applications,id,deleted_at,NULL',
            'to_ret' => 'nullable|array',
            'to_ret.*' => 'nullable|exists:applications,id,deleted_at,NULL',
            'comment' => 'required|string|max:191',
        ]);

        dispatch(new BulkAssignIdAppJob($request->all(), auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }
}
