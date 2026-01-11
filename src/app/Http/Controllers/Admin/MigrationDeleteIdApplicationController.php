<?php

namespace App\Http\Controllers\Admin;

use App\Models\Application;
use Illuminate\Http\Request;
use App\Jobs\BulkDeleteAppIdJob;
use App\Http\Controllers\Controller;
use App\Models\AppType;

class MigrationDeleteIdApplicationController extends Controller
{
    public function index()
    {
        return view('templates.crm.admin.migration.bulk_id_delete_app');
    }

    public function store(Request $request)
    {
        $this->validate(request(), [
            'app_ids' => 'required',
        ]);

        // remove INGOT- and spaces
        $app_ids = str_replace([
            'INGOT-',' '
        ], '', $request->app_ids);
        $app_ids = array_unique(explode(',', $app_ids));

        $app_ids = Application::query()
            ->whereHas('appType', function ($query) {
                $query->whereIn('name', AppType::$registrable);
            })
            ->userApplications()
            ->whereDoesntHave('mtAccount')
            ->whereIntegerInRaw('id', $app_ids)
            ->pluck('id')
            ->toArray();

        if (!$app_ids) {
            $request->session()->flash('info', trans('content.no_data_available'));

            return redirect()->back();
        }

        dispatch(new BulkDeleteAppIdJob($app_ids, auth()->user()));

        $request->session()->flash('success', trans('content.process_started'));

        return redirect()->back();
    }
}
